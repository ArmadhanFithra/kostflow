<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// UC-05: Kelola Profil (AF-01: hanya ubah nomor WhatsApp). Ubah password ada di Auth\PasswordController.
class ProfileController extends Controller
{
    public const FORMAT_WHATSAPP = '/^(\+62|62|0)8[0-9]{1,3}-?[0-9]{3,4}-?[0-9]{3,5}$/';

    public function edit(Request $request): View
    {
        return view('profile.edit', ['akun' => $request->user()->load('penghuni.kamar')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('updateProfil', [
            'no_whatsapp' => ['required', 'string', 'max:20', 'regex:'.self::FORMAT_WHATSAPP],
        ], [
            'no_whatsapp.regex' => 'Nomor WhatsApp harus nomor HP Indonesia yang valid, contoh 0812-3456-7890.',
        ]);

        $akun = $request->user();

        // no_whatsapp ada di akun dan penghuni (Catatan Temuan no. 5): simpan keduanya agar tetap sinkron.
        DB::transaction(function () use ($akun, $data) {
            $akun->update($data);
            $akun->penghuni?->update($data);
        });

        return back()->with('status', 'profil-diperbarui');
    }
}
