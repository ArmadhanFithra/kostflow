<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Penghuni;
use App\Models\Tagihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// UC-04 Kelola Tagihan Bulanan
class TagihanController extends Controller
{
    public function index(Request $request): View
    {
        $periode = $request->query('periode', now()->format('Y-m'));
        $status = $request->query('status');

        return view('pemilik.tagihan.index', [
            'periode' => $periode,
            'status' => $status,
            'daftarTagihan' => Tagihan::with(['penghuni', 'kamar'])->where('periode', $periode)
                ->when($status, fn ($q) => $q->where('status_tagihan', $status))
                ->orderBy('id_kamar')->get(),
        ]);
    }

    // Buat tagihan massal untuk semua penghuni aktif pada satu periode.
    public function store(Request $request): RedirectResponse
    {
        $periode = $request->validate(['periode' => ['required', 'date_format:Y-m']])['periode'];
        $jatuhTempo = Carbon::createFromFormat('Y-m-d', $periode.'-01')
            ->day(min(config('kostflow.tanggal_jatuh_tempo'), 28));

        $dibuat = 0;
        $dilewati = [];
        DB::transaction(function () use ($periode, $jatuhTempo, &$dibuat, &$dilewati) {
            foreach (Penghuni::aktif()->with('kamar')->get() as $p) {
                if (! $p->kamar || $p->kamar->status_kamar === 'nonaktif') { // EF-01
                    $dilewati[] = $p->nama_penghuni.' (kamar nonaktif)';
                    continue;
                }
                if (Tagihan::where('id_penghuni', $p->id_penghuni)->where('periode', $periode)->exists()) {
                    continue; // satu tagihan per penghuni per periode
                }
                // shortcut: nominal = tarif kamar per penghuni; ubah jika kamar berdua dibagi dua.
                $tarif = $p->kamar->tarif_kamar;
                Tagihan::create([
                    'kode_tagihan' => 'INV-KF-'.str_replace('-', '', $periode).'-'.$p->kamar->nomor_kamar.'-'.$p->id_penghuni,
                    'id_penghuni' => $p->id_penghuni, 'id_kamar' => $p->id_kamar, 'periode' => $periode,
                    'nominal_tagihan' => $tarif, 'biaya_utility' => 0, 'total_tagihan' => $tarif, 'sisa_tagihan' => $tarif,
                    'tanggal_jatuh_tempo' => $jatuhTempo, 'status_tagihan' => 'belum_bayar',
                ]);
                $dibuat++;
            }
        });

        $pesan = "{$dibuat} tagihan periode ".nama_periode($periode).' dibuat.';
        if ($dilewati) {
            $pesan .= ' Dilewati: '.implode(', ', $dilewati).'.';
        }

        return redirect()->route('pemilik.tagihan.index', ['periode' => $periode])->with('success', $pesan);
    }

    public function edit(Tagihan $tagihan): View
    {
        return view('pemilik.tagihan.edit', ['tagihan' => $tagihan->load('penghuni', 'kamar', 'pembayaran')]);
    }

    // AF-01: tambah biaya utilitas (listrik/air), total dan sisa dihitung ulang.
    public function update(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $tagihan->fill($request->validate([
            'nominal_tagihan' => ['required', 'numeric', 'gt:0'],
            'biaya_utility' => ['nullable', 'numeric', 'min:0'],
        ], ['nominal_tagihan.gt' => 'Nominal tagihan harus berupa angka positif.']) + ['biaya_utility' => 0]);
        $tagihan->biaya_utility ??= 0;
        $tagihan->hitungUlang();

        return redirect()->route('pemilik.tagihan.index', ['periode' => $tagihan->periode])
            ->with('success', "Tagihan {$tagihan->kode_tagihan} diperbarui. Total ".rupiah($tagihan->total_tagihan).'.');
    }
}
