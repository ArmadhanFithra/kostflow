<?php

namespace Tests\Feature\Pemilik;

use App\Models\Akun;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Tagihan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

// UC-09 Kelola Data Penghuni
class PenghuniTest extends TestCase
{
    use RefreshDatabase;

    private Kamar $kamar;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(Akun::factory()->pemilik()->create());
        $this->kamar = Kamar::create(['nomor_kamar' => '01', 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => 550000, 'kapasitas' => 1]);
    }

    private function tambah(array $data = [])
    {
        return $this->post('/pemilik/penghuni', $data + [
            'nama_penghuni' => 'Budi Santoso', 'no_whatsapp' => '0812-3456-7890', 'id_kamar' => $this->kamar->id_kamar,
            'tanggal_masuk' => '2026-12-01', 'username' => 'budi_01', 'password' => 'budi1234',
        ]);
    }

    public function test_tambah_penghuni_membuat_akun_dan_kamar_terisi(): void
    {
        $this->get('/pemilik/penghuni/create')->assertOk()->assertSee('Kamar 01');
        $this->tambah()->assertRedirect('/pemilik/penghuni');

        $akun = Akun::where('username', 'budi_01')->first();
        $this->assertSame('penghuni', $akun->role);
        $this->assertSame($akun->id_akun, Penghuni::first()->id_akun);
        $this->assertSame('terisi', $this->kamar->fresh()->status_kamar);
        $this->assertTrue(Auth::validate(['username' => 'budi_01', 'password' => 'budi1234']));
    }

    public function test_ef01_data_wajib_dan_whatsapp_valid(): void
    {
        $this->tambah(['nama_penghuni' => '', 'id_kamar' => '', 'no_whatsapp' => '12345'])
            ->assertSessionHasErrors(['nama_penghuni', 'id_kamar', 'no_whatsapp']);
        $this->assertSame(0, Penghuni::count());
    }

    public function test_kamar_penuh_ditolak(): void
    {
        $this->tambah();
        $this->tambah(['username' => 'andi_06'])->assertSessionHasErrors('id_kamar');
        $this->assertSame(1, Penghuni::count());
    }

    public function test_ubah_whatsapp_tersinkron_ke_akun_dan_reset_password(): void
    {
        $this->tambah();
        $p = Penghuni::first();

        $this->put("/pemilik/penghuni/{$p->id_penghuni}", ['nama_penghuni' => 'Budi S.', 'no_whatsapp' => '081111111111', 'password' => 'baru1234'])
            ->assertRedirect('/pemilik/penghuni');
        $this->assertSame('081111111111', $p->akun->fresh()->no_whatsapp);
        $this->assertTrue(Auth::validate(['username' => 'budi_01', 'password' => 'baru1234']));
    }

    public function test_hapus_penghuni_tanpa_tagihan_menghapus_akun(): void
    {
        $this->tambah();
        $this->delete('/pemilik/penghuni/'.Penghuni::first()->id_penghuni)->assertSessionHas('success');

        $this->assertSame(0, Penghuni::count());
        $this->assertNull(Akun::where('username', 'budi_01')->first());
        $this->assertSame('kosong', $this->kamar->fresh()->status_kamar);
    }

    public function test_hapus_penghuni_bertagihan_jadi_nonaktif_dan_akses_dicabut(): void
    {
        $this->tambah();
        $p = Penghuni::first();
        Tagihan::create(['kode_tagihan' => 'TG-1', 'id_penghuni' => $p->id_penghuni, 'id_kamar' => $this->kamar->id_kamar,
            'periode' => '2026-12', 'nominal_tagihan' => 550000, 'total_tagihan' => 550000, 'sisa_tagihan' => 550000]);

        $this->delete("/pemilik/penghuni/{$p->id_penghuni}");

        $this->assertSame('nonaktif', $p->fresh()->status_penghuni);
        $this->assertTrue($p->akun->fresh()->sedangDiblokir());
        $this->assertSame('kosong', $this->kamar->fresh()->status_kamar);
    }
}
