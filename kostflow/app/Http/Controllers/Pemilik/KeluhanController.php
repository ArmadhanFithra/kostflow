<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// UC-06 Kelola Keluhan Fasilitas
class KeluhanController extends Controller
{
    private const URUTAN = ['menunggu' => 0, 'sedang_diproses' => 1, 'selesai' => 2];

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $daftar = Keluhan::with(['penghuni', 'kamar'])
            ->when($status, fn ($q) => $q->where('status_keluhan', $status))
            ->orderByRaw("case status_keluhan when 'menunggu' then 0 when 'sedang_diproses' then 1 else 2 end")
            ->latest('tanggal_dibuat')->get();

        return view('pemilik.keluhan.index', [
            'status' => $status,
            'daftarKeluhan' => $daftar,
            'dipilih' => $request->query('pilih') ? Keluhan::with(['penghuni', 'kamar'])->find($request->query('pilih')) : $daftar->first(),
        ]);
    }

    public function update(Request $request, Keluhan $keluhan): RedirectResponse
    {
        $data = $request->validate([
            'status_keluhan' => ['required', 'in:menunggu,sedang_diproses,selesai'],
            'catatan_respon' => ['nullable', 'string', 'max:1000'], // AF-01
        ]);

        // Status hanya boleh maju: menunggu → sedang_diproses → selesai.
        if (self::URUTAN[$data['status_keluhan']] < self::URUTAN[$keluhan->status_keluhan]) {
            return back()->withInput()->withErrors(['status_keluhan' => 'Status keluhan tidak bisa dikembalikan ke tahap sebelumnya.']);
        }

        try {
            $keluhan->update($data);
        } catch (QueryException $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan status keluhan. Silakan coba lagi.'); // EF-01
        }

        return redirect()->route('pemilik.keluhan.index', ['pilih' => $keluhan->id_keluhan])->with('success', 'Status keluhan berhasil diperbarui.');
    }
}
