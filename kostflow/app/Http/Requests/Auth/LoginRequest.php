<?php

namespace App\Http\Requests\Auth;

use App\Models\Akun;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:pemilik,penghuni'], // tab "Masuk sebagai" (UC-01 AF-01)
        ];
    }

    /**
     * UC-01: verifikasi kredensial + blokir sementara setelah gagal lebih dari 5x berturut-turut.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $akun = Akun::where('username', $this->string('username'))->first();

        if ($akun?->status_blokir === 'terblokir' && ! $akun->sedangDiblokir()) {
            $akun->resetStatusLogin(); // masa blokir sudah lewat
        }

        if ($akun?->sedangDiblokir()) {
            $this->gagal($akun->blokir_sampai
                ? 'Akun diblokir sementara karena terlalu banyak percobaan login gagal. Coba lagi setelah pukul '
                    .$akun->blokir_sampai->format('H:i').'.'
                : 'Akses akun ini telah dicabut. Hubungi pemilik kos.');
        }

        if (! Auth::validate($this->only('username', 'password'))) {
            $akun?->catatGagalLogin();

            $this->gagal($akun?->sedangDiblokir()
                ? 'Login gagal lebih dari '.Akun::MAKS_GAGAL_LOGIN.' kali. Akun dikunci selama '
                    .$akun->durasi_blokir_menit.' menit.'
                : 'Username atau password salah.');
        }

        // Kredensial benar tapi tab salah: tidak dihitung sebagai gagal login.
        if ($akun->role !== $this->input('role')) {
            $this->gagal('Akun ini terdaftar sebagai '.($akun->isPemilik() ? 'Pemilik Kos' : 'Penghuni Kos')
                .'. Pilih tab yang sesuai.');
        }

        Auth::login($akun, $this->boolean('remember'));
        $akun->resetStatusLogin();
    }

    private function gagal(string $pesan): never
    {
        throw ValidationException::withMessages(['username' => $pesan]);
    }
}
