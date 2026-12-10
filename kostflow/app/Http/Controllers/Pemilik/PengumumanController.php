<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// UC-03 Kelola Pengumuman. Form dan daftar ada di satu halaman (sesuai Figma).
class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        return view('pemilik.pengumuman.index', [
            'daftarPengumuman' => Pengumuman::latest('tanggal_publikasi')->get(),
            'diubah' => $request->query('ubah') ? Pengumuman::findOrFail($request->query('ubah')) : new Pengumuman(['status_aktif' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Pengumuman::create($this->validasi($request) + ['tanggal_publikasi' => now()]);

        return redirect()->route('pemilik.pengumuman.index')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function update(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->update($this->validasi($request));

        return redirect()->route('pemilik.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()->route('pemilik.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'isi_pengumuman' => ['required', 'string', 'max:1000'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'isi_pengumuman.max' => 'Isi pengumuman maksimal 1000 karakter.',
        ]) + ['status_aktif' => $request->boolean('status_aktif')];
    }
}
