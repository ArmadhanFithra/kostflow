<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// UC-13 Lihat Tagihan & Riwayat Pembayaran, UC-12 Unggah Bukti Transfer
class TagihanController extends Controller
{
    public function index(Request $request): View
    {
        $penghuni = $request->user()->penghuni;
        abort_unless($penghuni, 403, 'Akun ini belum terhubung ke data penghuni.');

        $semua = $penghuni->tagihan()->with(['kamar', 'pembayaran' => fn ($q) => $q->latest('id_pembayaran')])
            ->orderByDesc('periode')->get();
        $riwayat = $semua
            ->when($request->query('periode'), fn ($c, $p) => $c->where('periode', $p))
            ->when($request->query('status'), fn ($c, $s) => $c->where('status_tagihan', $s));

        return view('penghuni.tagihan.index', [
            'aktif' => $semua->where('status_tagihan', '!=', 'lunas')->sortBy('periode')->first(),
            'riwayat' => $riwayat,
            'rekening' => config('kostflow.rekening'),
        ]);
    }

    public function unggah(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $this->pastikanMilik($request, $tagihan);

        if (in_array($tagihan->status_tagihan, ['lunas', 'menunggu_verifikasi'])) {
            return back()->with('error', 'Tagihan ini sudah lunas atau buktinya sedang diverifikasi.');
        }

        $data = $request->validate([
            'file_bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'catatan_transfer' => ['nullable', 'string', 'max:255'],
        ], [
            'file_bukti.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'file_bukti.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        DB::transaction(function () use ($request, $tagihan, $data) {
            Pembayaran::create([
                'id_tagihan' => $tagihan->id_tagihan,
                'metode_pembayaran' => 'transfer',
                'nominal' => $tagihan->sisa_tagihan,
                'sisa_tagihan' => $tagihan->sisa_tagihan,
                'file_bukti' => $request->file('file_bukti')->store('bukti'), // disk local (private), bukan public
                'catatan_transfer' => $data['catatan_transfer'] ?? null,
                'status_verifikasi' => 'menunggu_verifikasi',
                'tanggal_bayar' => now(),
            ]);
            $tagihan->hitungUlang();
        });

        return back()->with('success', 'Bukti transfer terkirim. Menunggu verifikasi pemilik kos.');
    }

    // AF-01 UC-13: kwitansi PDF untuk tagihan lunas
    public function kwitansi(Request $request, Tagihan $tagihan): Response
    {
        $this->pastikanMilik($request, $tagihan);
        abort_unless($tagihan->status_tagihan === 'lunas', 404);

        $tagihan->load(['penghuni', 'kamar', 'pembayaran' => fn ($q) => $q->where('status_verifikasi', 'disetujui')]);

        return Pdf::loadView('penghuni.tagihan.kwitansi', compact('tagihan'))->download("Kwitansi-{$tagihan->kode_tagihan}.pdf");
    }

    private function pastikanMilik(Request $request, Tagihan $tagihan): void
    {
        abort_unless($tagihan->id_penghuni === $request->user()->penghuni?->id_penghuni, 403);
    }
}
