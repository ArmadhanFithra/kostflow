<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// UC-02 Kelola Pembayaran: verifikasi transfer, catat tunai, catat cicilan
class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        Tagihan::tandaiTertunggak(); // UC-02 Basic Flow langkah 2

        return view('pemilik.pembayaran.index', [
            'status' => $status,
            'daftarTagihan' => Tagihan::with(['penghuni', 'kamar', 'pembayaran' => fn ($q) => $q->latest('id_pembayaran')])
                ->when($status, fn ($q) => $q->where('status_tagihan', $status))
                ->orderByRaw("status_tagihan = 'menunggu_verifikasi' desc")->orderByDesc('periode')->orderBy('id_kamar')
                ->paginate(20)->withQueryString(),
        ]);
    }

    public function verifikasi(Pembayaran $pembayaran): View
    {
        return view('pemilik.pembayaran.verifikasi', ['pembayaran' => $pembayaran->load('tagihan.penghuni', 'tagihan.kamar')]);
    }

    public function putuskan(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        if ($pembayaran->status_verifikasi !== 'menunggu_verifikasi') {
            return redirect()->route('pemilik.pembayaran.index')->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya.');
        }

        $data = $request->validate([
            'keputusan' => ['required', 'in:setuju,tolak'],
            'alasan_penolakan' => ['required_if:keputusan,tolak', 'nullable', 'string', 'max:500'],
        ], ['alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi jika bukti ditolak.']);

        $tagihan = $pembayaran->tagihan;
        DB::transaction(function () use ($data, $pembayaran, $tagihan) {
            $setuju = $data['keputusan'] === 'setuju';
            $pembayaran->update([
                'status_verifikasi' => $setuju ? 'disetujui' : 'ditolak',
                'alasan_penolakan' => $setuju ? null : $data['alasan_penolakan'],
                'sisa_tagihan' => $setuju ? max(0, $tagihan->sisa_tagihan - $pembayaran->nominal) : $tagihan->sisa_tagihan,
            ]);
            $tagihan->hitungUlang();
        });

        return redirect()->route('pemilik.pembayaran.index')->with('success', $data['keputusan'] === 'setuju'
            ? "Pembayaran {$tagihan->kode_tagihan} disetujui. Status tagihan: ".str_replace('_', ' ', $tagihan->status_tagihan).'.'
            : "Bukti transfer {$tagihan->kode_tagihan} ditolak. Penghuni bisa mengunggah ulang.");
    }

    public function create(Request $request): View
    {
        return view('pemilik.pembayaran.create', [
            'daftarTagihan' => Tagihan::with('penghuni', 'kamar')->belumLunas()
                ->where('status_tagihan', '!=', 'menunggu_verifikasi')->orderBy('periode')->get(),
            'dipilih' => $request->query('tagihan'),
        ]);
    }

    // Catat pembayaran tunai (lunas penuh) atau cicilan; langsung dianggap disetujui.
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_tagihan' => ['required', 'exists:tagihan,id_tagihan'],
            'jenis' => ['required', 'in:lunas,cicilan'],
            'nominal' => ['required_if:jenis,cicilan', 'nullable', 'numeric', 'gt:0'],
        ], ['nominal.required_if' => 'Nominal cicilan wajib diisi.', 'nominal.gt' => 'Nominal harus berupa angka positif.']);

        $tagihan = Tagihan::find($data['id_tagihan']);
        if (in_array($tagihan->status_tagihan, ['lunas', 'menunggu_verifikasi'])) {
            return back()->withInput()->withErrors(['id_tagihan' => 'Tagihan sudah lunas atau ada bukti transfer yang belum diverifikasi.']);
        }

        $lunas = $data['jenis'] === 'lunas';
        $nominal = $lunas ? $tagihan->sisa_tagihan : $data['nominal'];
        if (! $lunas && $nominal >= $tagihan->sisa_tagihan) {
            return back()->withInput()->withErrors(['nominal' => 'Nominal cicilan harus kurang dari sisa tagihan ('.rupiah($tagihan->sisa_tagihan).'). Pilih "Lunas Penuh" jika membayar semuanya.']);
        }

        DB::transaction(function () use ($tagihan, $lunas, $nominal) {
            Pembayaran::create([
                'id_tagihan' => $tagihan->id_tagihan,
                'metode_pembayaran' => $lunas ? 'tunai' : 'cicilan',
                'nominal' => $nominal,
                'nominal_cicilan' => $lunas ? 0 : $nominal,
                'sisa_tagihan' => $tagihan->sisa_tagihan - $nominal,
                'status_verifikasi' => 'disetujui',
                'tanggal_bayar' => now(),
            ]);
            $tagihan->hitungUlang();
        });

        return redirect()->route('pemilik.pembayaran.index')
            ->with('success', 'Pembayaran '.rupiah($nominal)." untuk {$tagihan->kode_tagihan} dicatat. Sisa tagihan ".rupiah($tagihan->sisa_tagihan).'.');
    }
}
