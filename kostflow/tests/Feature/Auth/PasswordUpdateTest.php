<?php

namespace Tests\Feature\Auth;

use App\Models\Akun;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

// UC-05 Ubah Password
class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    private function ubah(Akun $akun, string $lama, string $baru, ?string $ulang = null)
    {
        return $this->actingAs($akun)->from('/profil')->put('/password', [
            'password_lama' => $lama,
            'password' => $baru,
            'password_confirmation' => $ulang ?? $baru,
        ]);
    }

    public function test_password_bisa_diubah(): void
    {
        $akun = Akun::factory()->create();

        $this->ubah($akun, 'rahasia123', 'baru4567')->assertSessionHasNoErrors()->assertRedirect('/profil');

        $this->assertTrue(Hash::check('baru4567', $akun->fresh()->password));
    }

    public function test_password_baru_wajib_6_karakter_huruf_dan_angka(): void
    {
        $akun = Akun::factory()->create();

        $this->ubah($akun, 'rahasia123', 'ab12')->assertSessionHasErrorsIn('updatePassword', 'password');
        $this->ubah($akun, 'rahasia123', 'hanyahuruf')->assertSessionHasErrorsIn('updatePassword', 'password');
        $this->ubah($akun, 'rahasia123', '12345678')->assertSessionHasErrorsIn('updatePassword', 'password');
        $this->ubah($akun, 'rahasia123', 'baru4567', 'beda4567')->assertSessionHasErrorsIn('updatePassword', 'password');

        $this->assertTrue(Hash::check('rahasia123', $akun->fresh()->password));
    }

    public function test_ef01_password_lama_salah_lebih_dari_3_kali_proses_dihentikan(): void
    {
        $akun = Akun::factory()->create();

        for ($i = 1; $i <= 3; $i++) {
            $this->ubah($akun, 'salahsalah', 'baru4567')->assertSessionHasErrorsIn('updatePassword', 'password_lama');
            $this->assertAuthenticated();
        }

        $this->ubah($akun, 'salahsalah', 'baru4567')->assertRedirect('/login'); // salah ke-4
        $this->assertGuest();
        $this->assertTrue(Hash::check('rahasia123', $akun->fresh()->password));

        // Login ulang mereset hitungan
        $this->post('/login', ['username' => $akun->username, 'password' => 'rahasia123', 'role' => 'penghuni']);
        $this->assertSame(0, $akun->fresh()->gagal_ubah_sandi);
    }
}
