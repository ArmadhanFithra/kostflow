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
            DB::transaction(function () use ($penghuni, $kamar) {
                $penghuni->update(['status_penghuni' => 'nonaktif', 'tanggal_keluar' => $penghuni->tanggal_keluar ?? today()]);
                $penghuni->akun?->update(['status_blokir' => 'terblokir', 'blokir_sampai' => null]);
                $kamar?->perbaruiStatus();
            });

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
