<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// UC-07 Kelola Data Kamar
class KamarController extends Controller
{
    public function index(): View
    {
        return view('pemilik.kamar.index', [
            'daftarKamar' => Kamar::with('penghuniAktif')->orderBy('nomor_kamar')->get(),
        ]);
    }

    public function create(): View
    {
        return view('pemilik.kamar.form', ['kamar' => new Kamar(['tipe_kamar' => 'Sendiri', 'kapasitas' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $kamar = Kamar::create(['status_kamar' => ($data['status_kamar'] ?? null) === 'nonaktif' ? 'nonaktif' : 'kosong'] + $data);

        return redirect()->route('pemilik.kamar.index')->with('success', "Kamar {$kamar->nomor_kamar} berhasil ditambahkan.");
    }

    public function edit(Kamar $kamar): View
    {
        return view('pemilik.kamar.form', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        $data = $this->validasi($request, $kamar);
        $adaPenghuni = $kamar->penghuniAktif()->exists();

        // AF-01: status hanya bisa diubah manual (kosong ↔ nonaktif) jika kamar tidak ditempati.
        if ($adaPenghuni && ($data['status_kamar'] ?? null) === 'nonaktif') {
            return back()->withInput()->withErrors(['status_kamar' => 'Kamar masih ditempati penghuni aktif, status tidak bisa diubah.']);
        }
        if ($adaPenghuni && $data['kapasitas'] < $kamar->penghuniAktif()->count()) {
            return back()->withInput()->withErrors(['kapasitas' => 'Kapasitas lebih kecil dari jumlah penghuni aktif di kamar ini.']);
        }

        // Status terisi/kosong ditentukan sistem dari penghuni aktif; pemilik hanya bisa memilih nonaktif.
        $data['status_kamar'] = $adaPenghuni ? 'terisi' : (($data['status_kamar'] ?? null) === 'nonaktif' ? 'nonaktif' : 'kosong');
        $kamar->update($data);

        return redirect()->route('pemilik.kamar.index')->with('success', "Kamar {$kamar->nomor_kamar} berhasil diperbarui.");
    }

    public function destroy(Kamar $kamar): RedirectResponse
    {
        // Rule UC-07: dilarang hapus kamar yang masih terikat penghuni aktif.
        if ($kamar->penghuniAktif()->exists()) {
            return back()->with('error', "Kamar {$kamar->nomor_kamar} masih ditempati penghuni aktif, tidak bisa dihapus.");
        }
        if ($kamar->penghuni()->exists() || $kamar->tagihan()->exists() || $kamar->keluhan()->exists()) {
            return back()->with('error', "Kamar {$kamar->nomor_kamar} punya riwayat penghuni/tagihan. Ubah statusnya menjadi nonaktif saja.");
        }

        $kamar->delete();

        return back()->with('success', "Kamar {$kamar->nomor_kamar} berhasil dihapus.");
    }

    private function validasi(Request $request, ?Kamar $kamar = null): array
    {
        return $request->validate([
            'nomor_kamar' => ['required', 'string', 'max:20', Rule::unique('kamar', 'nomor_kamar')->ignore($kamar)],
            'tipe_kamar' => ['required', 'string', 'max:50'],
            'tarif_kamar' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:10'],
            'status_kamar' => ['nullable', 'in:kosong,terisi,nonaktif'],
        ], [
            'nomor_kamar.unique' => 'Nomor kamar :input sudah terdaftar di sistem.',
            'tarif_kamar.gt' => 'Tarif kamar harus berupa angka positif.',
        ]);
    }
}
