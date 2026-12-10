<?php

use App\Http\Controllers\BerkasPrivatController;
use App\Http\Controllers\Pemilik;
use App\Http\Controllers\Penghuni;
use App\Http\Controllers\ProfileController;
use App\Models\Kamar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Titik masuk setelah login: arahkan ke dashboard sesuai role.
Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->role.'.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard', fn () => view('pemilik.dashboard', [
        'totalKamar' => Kamar::count(),
        'kamarTerisi' => Kamar::where('status_kamar', 'terisi')->count(),
        'pemasukan' => DB::table('v_laporan_bulanan')->where('periode', now()->format('Y-m'))
            ->value('total_pemasukan_terverifikasi') ?? 0,
        'menunggu' => \App\Models\Pembayaran::where('status_verifikasi', 'menunggu_verifikasi')->count(),
        'tertunggak' => \App\Models\Tagihan::where('status_tagihan', 'tertunggak')->count(),
        'keluhanBaru' => \App\Models\Keluhan::where('status_keluhan', 'menunggu')->count(),
    ]))->name('dashboard');

    Route::resource('kamar', Pemilik\KamarController::class)->except('show')->parameters(['kamar' => 'kamar']);
    Route::get('/penghuni/{penghuni}/pindah', [Pemilik\PenghuniController::class, 'formPindah'])->name('penghuni.form-pindah');
    Route::post('/penghuni/{penghuni}/pindah', [Pemilik\PenghuniController::class, 'pindah'])->name('penghuni.pindah');
    Route::get('/penghuni/{penghuni}/keluar', [Pemilik\PenghuniController::class, 'formKeluar'])->name('penghuni.form-keluar');
    Route::post('/penghuni/{penghuni}/keluar', [Pemilik\PenghuniController::class, 'keluar'])->name('penghuni.keluar');
    Route::resource('penghuni', Pemilik\PenghuniController::class)->except('show')->parameters(['penghuni' => 'penghuni']);
    Route::resource('tagihan', Pemilik\TagihanController::class)->only(['index', 'store', 'edit', 'update'])->parameters(['tagihan' => 'tagihan']);
    Route::get('/pembayaran', [Pemilik\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/catat', [Pemilik\PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran', [Pemilik\PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/{pembayaran}/verifikasi', [Pemilik\PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    Route::post('/pembayaran/{pembayaran}/verifikasi', [Pemilik\PembayaranController::class, 'putuskan'])->name('pembayaran.putuskan');
    Route::resource('pengumuman', Pemilik\PengumumanController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['pengumuman' => 'pengumuman']);
    Route::get('/keluhan', [Pemilik\KeluhanController::class, 'index'])->name('keluhan.index');
    Route::put('/keluhan/{keluhan}', [Pemilik\KeluhanController::class, 'update'])->name('keluhan.update');
    Route::get('/laporan', [Pemilik\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [Pemilik\LaporanController::class, 'pdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [Pemilik\LaporanController::class, 'excel'])->name('laporan.excel');
});

Route::middleware(['auth', 'role:penghuni'])->prefix('penghuni')->name('penghuni.')->group(function () {
    Route::redirect('/dashboard', '/penghuni/tagihan')->name('dashboard');
    Route::get('/tagihan', [Penghuni\TagihanController::class, 'index'])->name('tagihan.index');
    Route::post('/tagihan/{tagihan}/bukti', [Penghuni\TagihanController::class, 'unggah'])->name('tagihan.unggah');
    Route::get('/tagihan/{tagihan}/kwitansi', [Penghuni\TagihanController::class, 'kwitansi'])->name('tagihan.kwitansi');
    Route::get('/pengumuman', fn () => view('penghuni.pengumuman.index', [
        'daftarPengumuman' => \App\Models\Pengumuman::where('status_aktif', true)->latest('tanggal_publikasi')->get(),
    ]))->name('pengumuman.index');
    Route::get('/keluhan', [Penghuni\KeluhanController::class, 'index'])->name('keluhan.index');
    Route::post('/keluhan', [Penghuni\KeluhanController::class, 'store'])->name('keluhan.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/bukti/{pembayaran}', [BerkasPrivatController::class, 'bukti'])->name('bukti');
    Route::get('/foto-keluhan/{keluhan}', [BerkasPrivatController::class, 'fotoKeluhan'])->name('foto-keluhan');
});

require __DIR__.'/auth.php';
