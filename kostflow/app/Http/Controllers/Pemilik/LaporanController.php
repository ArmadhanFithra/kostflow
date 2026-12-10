<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

// UC-11 Lihat Laporan & Rekapitulasi Keuangan (sumber: view v_laporan_bulanan)
class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        return view('pemilik.laporan.index', $this->data($request));
    }

    public function pdf(Request $request): Response
    {
        $data = $this->data($request);
        abort_unless($data['ringkasan'], 404, 'Data laporan kosong untuk periode ini.');

        return Pdf::loadView('pemilik.laporan.pdf', $data)->download("Laporan-KostFlow-{$data['periode']}.pdf");
    }

    // AF-01: ekspor Excel .xlsx (butuh ekstensi PHP zip)
    public function excel(Request $request): BinaryFileResponse
    {
        $data = $this->data($request);
        abort_unless($data['ringkasan'], 404, 'Data laporan kosong untuk periode ini.');

        $file = tempnam(sys_get_temp_dir(), 'lap').'.xlsx';
        $tebal = (new Style)->setFontBold();
        $xlsx = new Writer;
        $xlsx->openToFile($file);
        $xlsx->addRow(Row::fromValues(['Laporan Keuangan KostFlow — '.nama_periode($data['periode'])], $tebal));
        $xlsx->addRow(Row::fromValues([]));
        foreach ([
            ['Jumlah tagihan', (int) $data['ringkasan']->jumlah_tagihan],
            ['Total nilai tagihan', (float) $data['ringkasan']->total_nilai_tagihan],
            ['Total pemasukan terverifikasi', (float) $data['ringkasan']->total_pemasukan_terverifikasi],
            ['Total sisa tagihan', (float) $data['ringkasan']->total_sisa_tagihan],
            ['Tingkat hunian (%)', $data['hunian']],
        ] as $baris) {
            $xlsx->addRow(Row::fromValues($baris));
        }
        $xlsx->addRow(Row::fromValues([]));
        $xlsx->addRow(Row::fromValues(['Tanggal', 'Kode Invoice', 'Kamar', 'Penghuni', 'Metode', 'Nominal'], $tebal));
        foreach ($data['transaksi'] as $b) {
            $xlsx->addRow(Row::fromValues([
                $b->tanggal_bayar?->format('d/m/Y H:i'), $b->tagihan->kode_tagihan, $b->tagihan->kamar?->nomor_kamar,
                $b->tagihan->penghuni?->nama_penghuni, ucfirst($b->metode_pembayaran), (float) $b->nominal,
            ]));
        }
        $xlsx->addRow(Row::fromValues(['', '', '', '', 'TOTAL', (float) $data['transaksi']->sum('nominal')], $tebal));
        $xlsx->close();

        return response()->download($file, "Laporan-KostFlow-{$data['periode']}.xlsx")->deleteFileAfterSend();
    }

    private function data(Request $request): array
    {
        $periode = $request->validate(['periode' => ['nullable', 'date_format:Y-m']])['periode'] ?? now()->format('Y-m');
        $kamarDisewakan = Kamar::where('status_kamar', '!=', 'nonaktif')->count();

        return [
            'periode' => $periode,
            'ringkasan' => DB::table('v_laporan_bulanan')->where('periode', $periode)->first(),
            'transaksi' => Pembayaran::with('tagihan.kamar', 'tagihan.penghuni')->where('status_verifikasi', 'disetujui')
                ->whereHas('tagihan', fn ($q) => $q->where('periode', $periode))->orderBy('tanggal_bayar')->get(),
            // shortcut: hunian = kondisi kamar saat ini, bukan histori periode; butuh tabel riwayat hunian kalau mau per bulan.
            'kamarTerisi' => Kamar::where('status_kamar', 'terisi')->count(),
            'kamarDisewakan' => $kamarDisewakan,
            'hunian' => $kamarDisewakan ? round(Kamar::where('status_kamar', 'terisi')->count() / $kamarDisewakan * 100) : 0,
        ];
    }
}
