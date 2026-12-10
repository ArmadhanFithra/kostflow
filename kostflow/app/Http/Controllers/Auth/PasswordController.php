<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

// UC-05: Ubah Password
class PasswordController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('updatePassword', [
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(6)->letters()->numbers()],
        ], [], ['password' => 'Password baru']);

        $akun = $request->user();

        if (! Hash::check($data['password_lama'], $akun->password)) {
            $akun->increment('gagal_ubah_sandi');

            // EF-01 + Rule: salah lebih dari 3x → hentikan proses, wajib login ulang (hitungan di-reset saat login).
            if ($akun->gagal_ubah_sandi > Akun::MAKS_SALAH_SANDI_LAMA) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'username' => 'Password lama salah lebih dari '.Akun::MAKS_SALAH_SANDI_LAMA
                        .' kali. Proses ubah password dihentikan, silakan login ulang.',
                ]);
            }

            throw ValidationException::withMessages([
                'password_lama' => 'Password lama salah ('.$akun->gagal_ubah_sandi.'x). Jika salah lebih dari '
                    .Akun::MAKS_SALAH_SANDI_LAMA.'x, proses ubah password dihentikan.',
            ])->errorBag('updatePassword');
        }

        $akun->forceFill(['password' => $data['password'], 'gagal_ubah_sandi' => 0])->save();

        return back()->with('status', 'password-diperbarui');
    }
}
