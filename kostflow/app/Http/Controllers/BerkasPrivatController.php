<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

// File unggahan disimpan privat; hanya pemilik kos atau penghuni pemilik data yang boleh membuka.
class BerkasPrivatController extends Controller
{
    public function bukti(Request $request, Pembayaran $pembayaran): StreamedResponse
    {
        return $this->kirim($request, $pembayaran->tagihan->id_penghuni, $pembayaran->file_bukti);
    }

    public function fotoKeluhan(Request $request, Keluhan $keluhan): StreamedResponse
    {
        return $this->kirim($request, $keluhan->id_penghuni, $keluhan->file_foto);
    }

    private function kirim(Request $request, int $idPenghuni, ?string $path): StreamedResponse
    {
        $akun = $request->user();
        abort_unless($akun->isPemilik() || $idPenghuni === $akun->penghuni?->id_penghuni, 403);
        abort_unless($path && Storage::exists($path), 404);

        return Storage::response($path);
    }
}
