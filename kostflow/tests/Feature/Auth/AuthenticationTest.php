<?php

namespace Tests\Feature\Auth;

use App\Models\Akun;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// UC-01 Login Pengguna
class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function login(string $username, string $password, string $role = 'penghuni')
    {
        return $this->post('/login', compact('username', 'password', 'role'));
    }

    public function test_halaman_login_bisa_dibuka(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Username');
    }

    public function test_penghuni_login_diarahkan_ke_dashboard_penghuni(): void
    {
        $akun = Akun::factory()->create(['username' => 'budi_01']);

        $this->login('budi_01', 'rahasia123')->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($akun);
        $this->get('/dashboard')->assertRedirect('/penghuni/dashboard');
    }

    public function test_pemilik_login_diarahkan_ke_dashboard_pemilik(): void
    {
        Akun::factory()->pemilik()->create(['username' => 'pemilik_kost']);

        $this->login('pemilik_kost', 'rahasia123', 'pemilik');
        $this->get('/dashboard')->assertRedirect('/pemilik/dashboard');
        $this->get('/pemilik/dashboard')->assertOk()->assertSee('Total Kamar');
    }

    public function test_constraint_password_case_sensitive(): void
    {
        Akun::factory()->create(['username' => 'budi_01']); // password: rahasia123

        $this->login('budi_01', 'RAHASIA123')->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_af01_tab_role_salah_ditolak_tanpa_dihitung_gagal(): void
    {
        $akun = Akun::factory()->pemilik()->create(['username' => 'pemilik_kost']);

        $this->login('pemilik_kost', 'rahasia123', 'penghuni')->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->assertSame(0, $akun->fresh()->jumlah_gagal_login);
    }

    public function test_ef01_kredensial_kosong_atau_salah_ditolak(): void
    {
        Akun::factory()->create(['username' => 'budi_01']);

        $this->login('', '')->assertSessionHasErrors(['username', 'password']);
        $this->login('budi_01', '123')->assertSessionHasErrors('password'); // kurang dari 6 karakter
        $this->login('budi_01', 'RAHASIA123')->assertSessionHasErrors('username'); // case-sensitive
        $this->login('tidak_ada', 'rahasia123')->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_gagal_lebih_dari_5_kali_akun_diblokir_sementara(): void
    {
        $akun = Akun::factory()->create(['username' => 'budi_01']);

        for ($i = 1; $i <= 5; $i++) {
            $this->login('budi_01', 'salahsalah');
        }
        $this->assertSame('normal', $akun->fresh()->status_blokir);

        $this->login('budi_01', 'salahsalah'); // percobaan ke-6
        $akun->refresh();
        $this->assertSame('terblokir', $akun->status_blokir);
        $this->assertNotNull($akun->blokir_sampai);

        // Password benar pun ditolak selama masa blokir
        $this->login('budi_01', 'rahasia123')->assertSessionHasErrors('username');
        $this->assertGuest();

        // Setelah masa blokir lewat, bisa login lagi dan hitungan di-reset
        $this->travel(16)->minutes();
        $this->login('budi_01', 'rahasia123');
        $this->assertAuthenticated();
        $this->assertSame(0, $akun->fresh()->jumlah_gagal_login);
        $this->assertSame('normal', $akun->fresh()->status_blokir);
    }

    public function test_login_berhasil_mereset_hitungan_gagal(): void
    {
        $akun = Akun::factory()->create(['username' => 'budi_01']);

        $this->login('budi_01', 'salahsalah');
        $this->login('budi_01', 'salahsalah');
        $this->login('budi_01', 'rahasia123');

        $this->assertSame(0, $akun->fresh()->jumlah_gagal_login);
    }

    public function test_akun_yang_aksesnya_dicabut_tidak_bisa_login(): void
    {
        Akun::factory()->create(['username' => 'budi_01', 'status_blokir' => 'terblokir', 'blokir_sampai' => null]);

        $this->login('budi_01', 'rahasia123')->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_role_middleware_menolak_role_lain(): void
    {
        $penghuni = Akun::factory()->create();
        $pemilik = Akun::factory()->pemilik()->create();

        $this->actingAs($penghuni)->get('/pemilik/dashboard')->assertForbidden();
        $this->actingAs($pemilik)->get('/penghuni/dashboard')->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/pemilik/dashboard')->assertRedirect('/login');
        $this->get('/profil')->assertRedirect('/login');
    }

    public function test_logout(): void
    {
        $this->actingAs(Akun::factory()->create())->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
