<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// UC-05 Kelola Profil (AF-01: hanya ubah nomor WhatsApp)
class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_profil_tampil_untuk_kedua_role(): void
    {
        $this->actingAs(Akun::factory()->pemilik()->create())->get('/profil')->assertOk()->assertSee('Pemilik Kos');
        $this->actingAs(Akun::factory()->create())->get('/profil')->assertOk()->assertSee('Penghuni Kos');
    }

    public function test_ubah_nomor_whatsapp_tersinkron_ke_data_penghuni(): void
    {
        $akun = Akun::factory()->create();
        $kamar = Kamar::create(['nomor_kamar' => '01', 'tarif_kamar' => 550000]);
        $penghuni = Penghuni::create([
            'id_akun' => $akun->id_akun, 'id_kamar' => $kamar->id_kamar,
            'nama_penghuni' => 'Budi', 'no_whatsapp' => $akun->no_whatsapp,
        ]);

        $this->actingAs($akun)->from('/profil')->patch('/profil', ['no_whatsapp' => '0813-1111-2222'])
            ->assertSessionHasNoErrors()->assertRedirect('/profil');

        $this->assertSame('0813-1111-2222', $akun->fresh()->no_whatsapp);
        $this->assertSame('0813-1111-2222', $penghuni->fresh()->no_whatsapp);
    }

    public function test_nomor_whatsapp_tidak_valid_ditolak(): void
    {
        $akun = Akun::factory()->create(['no_whatsapp' => '0812-3456-7890']);

        foreach (['', 'abc', '12345', '0212-3456-7890'] as $nomor) {
            $this->actingAs($akun)->patch('/profil', ['no_whatsapp' => $nomor])
                ->assertSessionHasErrorsIn('updateProfil', 'no_whatsapp');
        }

        $this->assertSame('0812-3456-7890', $akun->fresh()->no_whatsapp);
    }
}
