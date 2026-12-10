<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// UC-15 Kirim Keluhan Fasilitas
class KeluhanController extends Controller
{
    public function index(Request $request): View
    {
        $penghuni = $request->user()->penghuni;
        abort_unless($penghuni, 403, 'Akun ini belum terhubung ke data penghuni.');

        return view('penghuni.keluhan.index', ['daftarKeluhan' => $penghuni->keluhan()->latest('tanggal_dibuat')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $penghuni = $request->user()->penghuni;
        abort_unless($penghuni?->id_kamar, 403, 'Anda belum terdaftar di kamar mana pun.');

        $data = $request->validate([
            'deskripsi' => ['required', 'string', 'max:2000'],
            'file_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'], // AF-01: foto opsional
        ], [
            'deskripsi.required' => 'Deskripsi kendala fasilitas wajib diisi.',
            'file_foto.mimes' => 'Format foto harus JPG atau PNG.',
            'file_foto.image' => 'Format foto harus JPG atau PNG.',
            'file_foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        Keluhan::create([
            'id_penghuni' => $penghuni->id_penghuni,
            'id_kamar' => $penghuni->id_kamar,
            'deskripsi' => $data['deskripsi'],
            'file_foto' => $request->file('file_foto')?->store('keluhan'),
            'status_keluhan' => 'menunggu',
        ]);

        return back()->with('success', 'Keluhan terkirim ke pemilik kos. Pantau statusnya di daftar aduan.');
    }
}
