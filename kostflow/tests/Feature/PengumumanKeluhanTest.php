<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Kamar;
use App\Models\Keluhan;
use App\Models\Penghuni;
use App\Models\Pengumuman;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

// UC-03, UC-14, UC-15, UC-06
class PengumumanKeluhanTest extends TestCase
{
    use RefreshDatabase;

    private Akun $pemilik;
    private Akun $budi;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->pemilik = Akun::factory()->pemilik()->create();
        $this->budi = Akun::factory()->create();
        $kamar = Kamar::create(['nomor_kamar' => '01', 'tipe_kamar' => 'Sendiri', 'tarif_kamar' => 550000, 'kapasitas' => 1, 'status_kamar' => 'terisi']);
        Penghuni::create(['id_akun' => $this->budi->id_akun, 'id_kamar' => $kamar->id_kamar, 'nama_penghuni' => 'Budi Santoso', 'no_whatsapp' => '081234567890']);
    }

    public function test_uc03_uc14_pengumuman(): void
    {
        $this->actingAs($this->budi)->get('/penghuni/pengumuman')->assertSee('Belum ada pengumuman'); // UC-14 EF-01

        $this->actingAs($this->pemilik)->post('/pemilik/pengumuman', ['judul' => '', 'isi_pengumuman' => Str::repeat('a', 1001)])
            ->assertSessionHasErrors(['judul', 'isi_pengumuman']); // UC-03 EF-01
        $this->post('/pemilik/pengumuman', ['judul' => 'Kerja Bakti', 'isi_pengumuman' => 'Sabtu pagi', 'status_aktif' => '1']);
        $this->post('/pemilik/pengumuman', ['judul' => 'Draf Rahasia', 'isi_pengumuman' => 'Belum tayang']);

        $this->actingAs($this->budi)->get('/penghuni/pengumuman')->assertSee('Kerja Bakti')->assertDontSee('Draf Rahasia');

        $p = Pengumuman::where('judul', 'Kerja Bakti')->first();
        $this->actingAs($this->pemilik)->put("/pemilik/pengumuman/{$p->id_pengumuman}", ['judul' => 'Kerja Bakti Diundur', 'isi_pengumuman' => 'Minggu']);
        $this->assertFalse($p->fresh()->status_aktif);
        $this->delete("/pemilik/pengumuman/{$p->id_pengumuman}");
        $this->assertSame(1, Pengumuman::count());
    }

    public function test_uc15_kirim_keluhan_dengan_foto_opsional(): void
    {
        $this->actingAs($this->budi)->post('/penghuni/keluhan', ['deskripsi' => ''])->assertSessionHasErrors('deskripsi'); // EF-01
        $this->post('/penghuni/keluhan', ['deskripsi' => 'Keran bocor', 'file_foto' => UploadedFile::fake()->create('a.pdf', 10)])
            ->assertSessionHasErrors('file_foto');

        $this->post('/penghuni/keluhan', ['deskripsi' => 'Lampu mati']);
        $this->post('/penghuni/keluhan', ['deskripsi' => 'Keran bocor', 'file_foto' => UploadedFile::fake()->create('keran.jpg', 100, 'image/jpeg')]);

        $this->assertSame(2, Keluhan::count());
        $foto = Keluhan::whereNotNull('file_foto')->first();
        Storage::disk('local')->assertExists($foto->file_foto);
        $this->get('/penghuni/keluhan')->assertSee('Lampu mati')->assertSee('Keran bocor');
        $this->get("/foto-keluhan/{$foto->id_keluhan}")->assertOk();
    }

    public function test_uc06_tanggapi_keluhan_status_hanya_maju(): void
    {
        $this->actingAs($this->budi)->post('/penghuni/keluhan', ['deskripsi' => 'Keran bocor']);
        $k = Keluhan::first();

        $this->actingAs($this->pemilik)->get('/pemilik/dashboard')->assertSee('1 keluhan baru');
        $this->get('/pemilik/keluhan')->assertOk()->assertSee('Keran bocor');
        $this->put("/pemilik/keluhan/{$k->id_keluhan}", ['status_keluhan' => 'sedang_diproses', 'catatan_respon' => 'Tukang datang besok']);
        $this->assertSame('sedang_diproses', $k->fresh()->status_keluhan);

        $this->put("/pemilik/keluhan/{$k->id_keluhan}", ['status_keluhan' => 'menunggu'])->assertSessionHasErrors('status_keluhan');
        $this->actingAs($this->budi)->get('/penghuni/keluhan')->assertSee('Tukang datang besok');

        // EF-01: database gagal saat menyimpan → pesan coba lagi, data tidak berubah
        Keluhan::updating(fn () => throw new QueryException('mariadb', 'update keluhan', [], new \Exception('koneksi terputus')));
        $this->actingAs($this->pemilik)->put("/pemilik/keluhan/{$k->id_keluhan}", ['status_keluhan' => 'selesai'])
            ->assertSessionHas('error', 'Gagal menyimpan status keluhan. Silakan coba lagi.');
        Keluhan::flushEventListeners();
        $this->assertSame('sedang_diproses', $k->fresh()->status_keluhan);

        // Penghuni lain tidak boleh membuka foto keluhan orang lain
        $lain = Akun::factory()->create();
        $k->update(['file_foto' => 'keluhan/x.jpg']);
        $this->actingAs($lain)->get("/foto-keluhan/{$k->id_keluhan}")->assertForbidden();
    }
}
