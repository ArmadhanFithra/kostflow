<?php

namespace Tests\Feature\Pemilik;

use App\Models\Akun;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Tagihan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

// UC-10 Pindah Kamar, UC-08 Penghuni Keluar, UC-11 Laporan
class Fase5Test extends TestCase
{
    use RefreshDatabase;

    private Kamar $k1;
    private Kamar $k2;
    private Penghuni $budi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(Akun::factory()->pemilik()->create());
        $this->k1 = Kamar::create(['nomor_kamar' => '01', 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => 550000, 'kapasitas' => 1, 'status_kamar' => 'terisi']);
        $this->k2 = Kamar::create(['nomor_kamar' => '02', 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => 700000, 'kapasitas' => 1]);
        $akun = Akun::factory()->create();
        $this->budi = Penghuni::create(['id_akun' => $akun->id_akun, 'id_kamar' => $this->k1->id_kamar, 'nama_penghuni' => 'Budi', 'no_whatsapp' => '081234567890']);
    }

    private function tagihan(string $periode, float $sisa = 550000): Tagihan
    {
        return Tagihan::create(['kode_tagihan' => "INV-$periode", 'id_penghuni' => $this->budi->id_penghuni, 'id_kamar' => $this->budi->id_kamar,
            'periode' => $periode, 'nominal_tagihan' => 550000, 'total_tagihan' => 550000, 'sisa_tagihan' => $sisa,
            'status_tagihan' => $sisa > 0 ? 'belum_bayar' : 'lunas']);
    }

    public function test_uc10_pindah_kamar_dalam_satu_transaksi_dan_tarif_ikut_kamar_baru(): void
    {
        $this->get("/pemilik/penghuni/{$this->budi->id_penghuni}/pindah")->assertOk()->assertSee('Kamar 02');
        $this->post("/pemilik/penghuni/{$this->budi->id_penghuni}/pindah", ['id_kamar' => $this->k2->id_kamar])->assertSessionHas('success');

        $this->assertSame($this->k2->id_kamar, $this->budi->fresh()->id_kamar);
        $this->assertSame('kosong', $this->k1->fresh()->status_kamar);
        $this->assertSame('terisi', $this->k2->fresh()->status_kamar);

        $this->post('/pemilik/tagihan', ['periode' => '2027-01']);
        $this->assertEquals(700000, Tagihan::where('periode', '2027-01')->first()->nominal_tagihan);
    }

    public function test_uc10_ef01_kamar_tujuan_terisi_ditolak(): void
    {
        Penghuni::create(['id_kamar' => $this->k2->id_kamar, 'nama_penghuni' => 'Andi', 'no_whatsapp' => '081234567891']);

        $this->post("/pemilik/penghuni/{$this->budi->id_penghuni}/pindah", ['id_kamar' => $this->k2->id_kamar])->assertSessionHasErrors('id_kamar');
        $this->assertSame($this->k1->id_kamar, $this->budi->fresh()->id_kamar);
    }

    public function test_uc08_keluar_ditolak_jika_ada_tunggakan_lalu_berhasil_setelah_lunas(): void
    {
        $t = $this->tagihan('2026-12');
        $this->get("/pemilik/penghuni/{$this->budi->id_penghuni}/keluar")->assertSee('INV-2026-12');
        $this->post("/pemilik/penghuni/{$this->budi->id_penghuni}/keluar", ['tanggal_keluar' => '2026-12-31'])->assertSessionHas('error');
        $this->assertSame('aktif', $this->budi->fresh()->status_penghuni);

        $t->update(['sisa_tagihan' => 0, 'status_tagihan' => 'lunas']);
        $this->post("/pemilik/penghuni/{$this->budi->id_penghuni}/keluar", ['tanggal_keluar' => '2026-12-31', 'deposit_dikembalikan' => 200000])
            ->assertSessionHas('success');

        $b = $this->budi->fresh();
        $this->assertSame('nonaktif', $b->status_penghuni);
        $this->assertSame('2026-12-31', $b->tanggal_keluar->format('Y-m-d'));
        $this->assertEquals(200000, $b->deposit_dikembalikan);
        $this->assertSame('kosong', $this->k1->fresh()->status_kamar);
        $this->assertTrue($b->akun->sedangDiblokir());
    }

    public function test_uc11_laporan_tidak_menghitung_ganda_tagihan_cicilan(): void
    {
        $t = $this->tagihan('2026-10', 0);
        foreach ([200000, 350000] as $n) {
            Pembayaran::create(['id_tagihan' => $t->id_tagihan, 'metode_pembayaran' => 'cicilan', 'nominal' => $n, 'status_verifikasi' => 'disetujui']);
        }

        $baris = DB::table('v_laporan_bulanan')->where('periode', '2026-10')->first();
        $this->assertEquals(1, $baris->jumlah_tagihan);
        $this->assertEquals(550000, $baris->total_nilai_tagihan);
        $this->assertEquals(550000, $baris->total_pemasukan_terverifikasi);

        $this->get('/pemilik/laporan?periode=2026-10')->assertOk()->assertSee('Rp 550.000')->assertSee('INV-2026-10');
        $this->get('/pemilik/laporan?periode=2026-01')->assertSee('Data laporan kosong'); // EF-01
        $this->get('/pemilik/laporan/pdf?periode=2026-10')->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_uc11_af01_ekspor_excel(): void
    {
        if (! extension_loaded('zip')) {
            $this->markTestSkipped('Ekstensi PHP zip belum aktif (extension=zip di php.ini).');
        }
        $this->tagihan('2026-10', 0);

        $this->get('/pemilik/laporan/excel?periode=2026-10')->assertOk()->assertDownload('Laporan-KostFlow-2026-10.xlsx');
    }
}
