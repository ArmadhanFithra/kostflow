<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Tagihan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// UC-13, UC-12, UC-02
class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    private Akun $pemilik;
    private Akun $budi;
    private Tagihan $tagihan;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->pemilik = Akun::factory()->pemilik()->create();
        $this->budi = Akun::factory()->create(['username' => 'budi_01']);
        $kamar = Kamar::create(['nomor_kamar' => '01', 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => 550000, 'kapasitas' => 1, 'status_kamar' => 'terisi']);
        $p = Penghuni::create(['id_akun' => $this->budi->id_akun, 'id_kamar' => $kamar->id_kamar, 'nama_penghuni' => 'Budi Santoso', 'no_whatsapp' => '081234567890']);
        $this->tagihan = Tagihan::create(['kode_tagihan' => 'INV-1', 'id_penghuni' => $p->id_penghuni, 'id_kamar' => $kamar->id_kamar, 'periode' => now()->format('Y-m'),
            'nominal_tagihan' => 550000, 'total_tagihan' => 550000, 'sisa_tagihan' => 550000, 'tanggal_jatuh_tempo' => today()->addDays(5)]);
    }

    private function unggah(string $file = 'bukti.jpg', int $kb = 100)
    {
        return $this->actingAs($this->budi)->post("/penghuni/tagihan/{$this->tagihan->id_tagihan}/bukti", [
            'file_bukti' => UploadedFile::fake()->create($file, $kb), 'catatan_transfer' => 'BCA a.n. Budi',
        ]);
    }

    public function test_uc13_penghuni_hanya_melihat_tagihan_sendiri(): void
    {
        $this->actingAs($this->budi)->get('/penghuni/tagihan')->assertOk()->assertSee('INV-1')->assertSee('Rp 550.000');

        $lain = Akun::factory()->create();
        Penghuni::create(['id_akun' => $lain->id_akun, 'nama_penghuni' => 'Andi', 'no_whatsapp' => '081234567891']);
        $this->actingAs($lain)->get('/penghuni/tagihan')->assertDontSee('INV-1')->assertSee('Tidak ada tagihan aktif');
        $this->actingAs($lain)->post("/penghuni/tagihan/{$this->tagihan->id_tagihan}/bukti")->assertForbidden();
    }

    public function test_uc12_ef01_file_salah_format_atau_lebih_5mb_ditolak(): void
    {
        $this->unggah('bukti.exe')->assertSessionHasErrors('file_bukti');
        $this->unggah('bukti.jpg', 6000)->assertSessionHasErrors('file_bukti');
        $this->assertSame(0, Pembayaran::count());
    }

    public function test_alur_transfer_ditolak_lalu_unggah_ulang_disetujui_dan_kwitansi(): void
    {
        $this->unggah()->assertSessionHas('success');
        $bayar = Pembayaran::first();
        $this->assertSame('menunggu_verifikasi', $this->tagihan->fresh()->status_tagihan);
        $this->assertSame('BCA a.n. Budi', $bayar->catatan_transfer);
        Storage::disk('local')->assertExists($bayar->file_bukti);

        $this->actingAs($this->pemilik)->get('/pemilik/dashboard')->assertSee('1 bukti transfer menunggu verifikasi');
        $this->get("/bukti/{$bayar->id_pembayaran}")->assertOk();
        $this->post("/pemilik/pembayaran/{$bayar->id_pembayaran}/verifikasi", ['keputusan' => 'tolak'])->assertSessionHasErrors('alasan_penolakan');
        $this->post("/pemilik/pembayaran/{$bayar->id_pembayaran}/verifikasi", ['keputusan' => 'tolak', 'alasan_penolakan' => 'Buram']);
        $this->assertSame('ditolak', $this->tagihan->fresh()->status_tagihan);

        $this->actingAs($this->budi)->get('/penghuni/tagihan')->assertSee('Buram');
        $this->unggah();
        $baru = Pembayaran::latest('id_pembayaran')->first();
        $this->actingAs($this->pemilik)->post("/pemilik/pembayaran/{$baru->id_pembayaran}/verifikasi", ['keputusan' => 'setuju']);

        $t = $this->tagihan->fresh();
        $this->assertSame('lunas', $t->status_tagihan);
        $this->assertEquals(0, $t->sisa_tagihan);
        $this->actingAs($this->budi)->get("/penghuni/tagihan/{$t->id_tagihan}/kwitansi")->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_cicilan_lalu_tunai_melunasi(): void
    {
        $this->actingAs($this->pemilik)->get('/pemilik/pembayaran')->assertOk();
        $this->post('/pemilik/pembayaran', ['id_tagihan' => $this->tagihan->id_tagihan, 'jenis' => 'cicilan', 'nominal' => 600000])->assertSessionHasErrors('nominal');

        $this->post('/pemilik/pembayaran', ['id_tagihan' => $this->tagihan->id_tagihan, 'jenis' => 'cicilan', 'nominal' => 200000]);
        $this->assertSame('cicilan', $this->tagihan->fresh()->status_tagihan);
        $this->assertEquals(350000, $this->tagihan->fresh()->sisa_tagihan);

        $this->post('/pemilik/pembayaran', ['id_tagihan' => $this->tagihan->id_tagihan, 'jenis' => 'lunas']);
        $this->assertSame('lunas', $this->tagihan->fresh()->status_tagihan);
        $this->assertEquals(350000, Pembayaran::latest('id_pembayaran')->first()->nominal);
    }

    public function test_scheduler_menandai_tagihan_lewat_jatuh_tempo(): void
    {
        $this->tagihan->update(['tanggal_jatuh_tempo' => today()->subDay()]);

        $this->artisan('tagihan:tandai-tertunggak')->assertSuccessful();
        $this->assertSame('tertunggak', $this->tagihan->fresh()->status_tagihan);
    }

    public function test_uc02_buka_menu_pembayaran_memperbarui_status_keterlambatan(): void
    {
        $this->tagihan->update(['tanggal_jatuh_tempo' => today()->subDay()]);

        $this->actingAs($this->pemilik)->get('/pemilik/pembayaran')->assertOk()->assertSee('Tertunggak');
        $this->assertSame('tertunggak', $this->tagihan->fresh()->status_tagihan);
    }
}
