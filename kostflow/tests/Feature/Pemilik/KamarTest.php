<?php

namespace Tests\Feature\Pemilik;

use App\Models\Akun;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// UC-07 Kelola Data Kamar
class KamarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(Akun::factory()->pemilik()->create());
    }

    private function kamar(array $data = []): Kamar
    {
        return Kamar::create($data + ['nomor_kamar' => '01', 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => 550000, 'kapasitas' => 1]);
    }

    public function test_tambah_kamar(): void
    {
        $this->get('/pemilik/kamar')->assertOk();
        $this->post('/pemilik/kamar', ['nomor_kamar' => '07', 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => 600000, 'kapasitas' => 1])
            ->assertRedirect('/pemilik/kamar');

        $this->assertDatabaseHas('kamar', ['nomor_kamar' => '07', 'status_kamar' => 'kosong']);
        $this->get('/pemilik/kamar')->assertSee('Rp 600.000');
    }

    public function test_ef01_nomor_duplikat_dan_tarif_tidak_positif_ditolak(): void
    {
        $this->kamar();

        $this->post('/pemilik/kamar', ['nomor_kamar' => '01', 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => 0, 'kapasitas' => 1])
            ->assertSessionHasErrors(['nomor_kamar', 'tarif_kamar']);
        $this->assertSame(1, Kamar::count());
    }

    public function test_kamar_berpenghuni_aktif_tidak_bisa_dihapus_atau_dinonaktifkan(): void
    {
        $kamar = $this->kamar(['status_kamar' => 'terisi']);
        Penghuni::create(['id_kamar' => $kamar->id_kamar, 'nama_penghuni' => 'Budi', 'no_whatsapp' => '081234567890']);

        $this->delete("/pemilik/kamar/{$kamar->id_kamar}")->assertSessionHas('error');
        $this->put("/pemilik/kamar/{$kamar->id_kamar}", ['nomor_kamar' => '01', 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => 550000, 'kapasitas' => 1, 'status_kamar' => 'nonaktif'])
            ->assertSessionHasErrors('status_kamar');
        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar, 'status_kamar' => 'terisi']);
    }

    public function test_ubah_dan_hapus_kamar_kosong(): void
    {
        $kamar = $this->kamar();

        $this->put("/pemilik/kamar/{$kamar->id_kamar}", ['nomor_kamar' => '01A', 'tipe_kamar' => 'Berdua', 'tarif_kamar' => 800000, 'kapasitas' => 2, 'status_kamar' => 'nonaktif'])
            ->assertRedirect('/pemilik/kamar');
        $this->assertDatabaseHas('kamar', ['nomor_kamar' => '01A', 'status_kamar' => 'nonaktif', 'kapasitas' => 2]);

        $this->delete("/pemilik/kamar/{$kamar->id_kamar}")->assertSessionHas('success');
        $this->assertDatabaseMissing('kamar', ['id_kamar' => $kamar->id_kamar]);
    }
}
