<?php

namespace Tests\Feature\Pemilik;

use App\Models\Akun;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Tagihan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// UC-04 Kelola Tagihan Bulanan
class TagihanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(Akun::factory()->pemilik()->create());
        foreach ([['01', 550000, 'terisi'], ['02', 600000, 'nonaktif']] as [$no, $tarif, $status]) {
            $k = Kamar::create(['nomor_kamar' => $no, 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => $tarif, 'kapasitas' => 1, 'status_kamar' => $status]);
            Penghuni::create(['id_kamar' => $k->id_kamar, 'nama_penghuni' => "Penghuni $no", 'no_whatsapp' => '081234567890']);
        }
    }

    public function test_buat_tagihan_massal_sekali_per_periode_dan_lewati_kamar_nonaktif(): void
    {
        $this->post('/pemilik/tagihan', ['periode' => '2026-12'])->assertSessionHas('success');
        $this->post('/pemilik/tagihan', ['periode' => '2026-12']); // diulang: tidak dobel

        $this->assertSame(1, Tagihan::count());
        $t = Tagihan::first();
        $this->assertEquals(550000, $t->total_tagihan);
        $this->assertSame('2026-12-10', $t->tanggal_jatuh_tempo->format('Y-m-d'));
        $this->get('/pemilik/tagihan?periode=2026-12')->assertOk()->assertSee($t->kode_tagihan);
    }

    public function test_af01_biaya_utilitas_menghitung_ulang_total_dan_sisa(): void
    {
        $this->post('/pemilik/tagihan', ['periode' => '2026-12']);
        $t = Tagihan::first();

        $this->put("/pemilik/tagihan/{$t->id_tagihan}", ['nominal_tagihan' => 550000, 'biaya_utility' => 75000]);
        $this->assertEquals(625000, $t->fresh()->total_tagihan);
        $this->assertEquals(625000, $t->fresh()->sisa_tagihan);

        $this->put("/pemilik/tagihan/{$t->id_tagihan}", ['nominal_tagihan' => -5])->assertSessionHasErrors('nominal_tagihan');
    }
}
