<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ProfileController;
use App\Models\Akun;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

// UC-09 Kelola Data Penghuni (sekaligus membuat akun login penghuni)
class PenghuniController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'aktif');

        return view('pemilik.penghuni.index', [
            'status' => $status,
            'daftarPenghuni' => Penghuni::with(['kamar', 'akun'])
                ->when($status !== 'semua', fn ($q) => $q->where('status_penghuni', $status))
                ->orderBy('nama_penghuni')->get(),
        ]);
    }

    public function create(): View
    {
        return view('pemilik.penghuni.form', ['penghuni' => new Penghuni(['tanggal_masuk' => today()]), 'daftarKamar' => Kamar::tersedia()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan() + [
            'id_kamar' => ['required', 'exists:kamar,id_kamar'],
            'username' => ['required', 'alpha_dash', 'max:50', 'unique:akun,username'],
            'password' => ['required', Password::min(6)->letters()->numbers()],
        ], $this->pesan());

        $kamar = Kamar::find($data['id_kamar']);
        if (! $kamar->masihMuat()) {
            return back()->withInput()->withErrors(['id_kamar' => "Kamar {$kamar->nomor_kamar} nonaktif atau sudah penuh."]);
        }

        $penghuni = DB::transaction(function () use ($data, $kamar) {
            $akun = Akun::create([
                'username' => $data['username'], 'password' => $data['password'],
                'role' => 'penghuni', 'no_whatsapp' => $data['no_whatsapp'],
            ]);
            $penghuni = Penghuni::create(['id_akun' => $akun->id_akun, 'status_penghuni' => 'aktif']
                + collect($data)->only(['id_kamar', 'nama_penghuni', 'no_whatsapp', 'tanggal_masuk'])->all());
            $kamar->perbaruiStatus();

            return $penghuni;
        });

        return redirect()->route('pemilik.penghuni.index')
            ->with('success', "Penghuni {$penghuni->nama_penghuni} ditambahkan. Akun login: {$data['username']}.");
    }

    public function edit(Penghuni $penghuni): View
    {
        return view('pemilik.penghuni.form', ['penghuni' => $penghuni->load('akun', 'kamar'), 'daftarKamar' => collect()]);
    }

    public function update(Request $request, Penghuni $penghuni): RedirectResponse
    {
        $data = $request->validate($this->aturan() + [
            'password' => ['nullable', Password::min(6)->letters()->numbers()], // reset password oleh pemilik
        ], $this->pesan());

        DB::transaction(function () use ($data, $penghuni) {
            $penghuni->update(collect($data)->only(['nama_penghuni', 'no_whatsapp', 'tanggal_masuk'])->all());
            $penghuni->akun?->update(array_filter(['no_whatsapp' => $data['no_whatsapp'], 'password' => $data['password'] ?? null]));
        });

        return redirect()->route('pemilik.penghuni.index')->with('success', "Data {$penghuni->nama_penghuni} berhasil diperbarui.");
    }

    public function destroy(Penghuni $penghuni): RedirectResponse
    {
        $kamar = $penghuni->kamar;

        // Catatan Temuan no. 8: penghuni yang punya tagihan tidak dihapus, tapi dinonaktifkan dan aksesnya dicabut.
        if ($penghuni->tagihan()->exists()) {
            $penghuni->keluarkan();

            return back()->with('success', "{$penghuni->nama_penghuni} punya riwayat tagihan, jadi dinonaktifkan dan akses login dicabut.");
        }

        DB::transaction(function () use ($penghuni, $kamar) {
            $akun = $penghuni->akun;
            $penghuni->delete();
            $akun?->delete();
            $kamar?->perbaruiStatus();
        });

        return back()->with('success', "Data {$penghuni->nama_penghuni} berhasil dihapus.");
    }

    // UC-10 Pindah Kamar
    public function formPindah(Penghuni $penghuni): View
    {
        abort_unless($penghuni->status_penghuni === 'aktif', 404);

        return view('pemilik.penghuni.pindah', [
            'penghuni' => $penghuni->load('kamar'),
            'daftarKamar' => Kamar::tersedia()->reject(fn (Kamar $k) => $k->id_kamar === $penghuni->id_kamar),
        ]);
    }

    public function pindah(Request $request, Penghuni $penghuni): RedirectResponse
    {
        abort_unless($penghuni->status_penghuni === 'aktif', 404);
        $data = $request->validate(['id_kamar' => ['required', 'exists:kamar,id_kamar']], ['id_kamar.required' => 'Pilih kamar tujuan.']);

        $lama = $penghuni->kamar;
        $baru = Kamar::find($data['id_kamar']);
        if ($baru->is($lama) || ! $baru->masihMuat()) { // EF-01
            return back()->withErrors(['id_kamar' => "Kamar {$baru->nomor_kamar} sudah terisi atau tidak tersedia. Pilih kamar lain."]);
        }

        // Kamar lama jadi kosong & kamar baru jadi terisi dalam satu transaksi.
        DB::transaction(function () use ($penghuni, $lama, $baru) {
            $penghuni->update(['id_kamar' => $baru->id_kamar]);
            $lama?->perbaruiStatus();
            $baru->perbaruiStatus();
        });

        // AF-01: tagihan berikutnya otomatis memakai tarif kamar baru (tagihan dibuat dari kamar saat ini).
        return redirect()->route('pemilik.penghuni.index')->with('success',
            "{$penghuni->nama_penghuni} pindah dari Kamar {$lama?->nomor_kamar} ke Kamar {$baru->nomor_kamar}. Tarif ".rupiah($baru->tarif_kamar).' berlaku mulai tagihan berikutnya.');
    }

    // UC-08 Proses Penghuni Keluar
    public function formKeluar(Penghuni $penghuni): View
    {
        abort_unless($penghuni->status_penghuni === 'aktif', 404);

        return view('pemilik.penghuni.keluar', [
            'penghuni' => $penghuni->load('kamar'),
            'tunggakan' => $penghuni->tagihan()->where('sisa_tagihan', '>', 0)->orderBy('periode')->get(),
        ]);
    }

    public function keluar(Request $request, Penghuni $penghuni): RedirectResponse
    {
        abort_unless($penghuni->status_penghuni === 'aktif', 404);
        $data = $request->validate([
            'tanggal_keluar' => ['required', 'date'],
            'deposit_dikembalikan' => ['nullable', 'numeric', 'min:0'], // AF-01
        ]);

        $sisa = $penghuni->tagihan()->where('sisa_tagihan', '>', 0)->sum('sisa_tagihan');
        if ($sisa > 0) { // EF-01
            return back()->with('error', "{$penghuni->nama_penghuni} masih punya tagihan belum lunas sebesar ".rupiah($sisa).'. Selesaikan dulu sebelum proses keluar.');
        }

        $penghuni->keluarkan($data['tanggal_keluar'], (float) ($data['deposit_dikembalikan'] ?? 0));

        return redirect()->route('pemilik.penghuni.index')->with('success',
            "{$penghuni->nama_penghuni} resmi keluar dari Kamar {$penghuni->kamar?->nomor_kamar}. Akses login dicabut.");
    }

    private function aturan(): array
    {
        return [
            'nama_penghuni' => ['required', 'string', 'max:100'],
            'no_whatsapp' => ['required', 'string', 'max:20', 'regex:'.ProfileController::FORMAT_WHATSAPP],
            'tanggal_masuk' => ['nullable', 'date'],
        ];
    }

    private function pesan(): array
    {
        return [
            'no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid, contoh: 0812-3456-7890.',
            'username.unique' => 'Username :input sudah dipakai.',
        ];
    }
}
