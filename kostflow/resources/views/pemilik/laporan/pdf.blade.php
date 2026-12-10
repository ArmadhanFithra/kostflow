<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $periode }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; }
        h1 { color: #0d9488; margin: 0; font-size: 20px; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        td, th { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f1f5f9; }
        .kanan { text-align: right; }
    </style>
</head>
<body>
    <h1>KostFlow</h1>
    <p class="muted">Laporan Keuangan Periode {{ nama_periode($periode) }}</p>

    <table>
        <tr><td>Jumlah tagihan</td><td class="kanan">{{ $ringkasan->jumlah_tagihan }}</td></tr>
        <tr><td>Total nilai tagihan</td><td class="kanan">{{ rupiah($ringkasan->total_nilai_tagihan) }}</td></tr>
        <tr><td><b>Total pemasukan terverifikasi</b></td><td class="kanan"><b>{{ rupiah($ringkasan->total_pemasukan_terverifikasi) }}</b></td></tr>
        <tr><td>Total sisa tagihan</td><td class="kanan">{{ rupiah($ringkasan->total_sisa_tagihan) }}</td></tr>
        <tr><td>Tingkat hunian (saat dicetak)</td><td class="kanan">{{ $hunian }}% ({{ $kamarTerisi }}/{{ $kamarDisewakan }} kamar)</td></tr>
    </table>

    <table>
        <tr><th>Tanggal</th><th>Kode Invoice</th><th>Kamar</th><th>Penghuni</th><th>Metode</th><th class="kanan">Nominal</th></tr>
        @forelse ($transaksi as $b)
            <tr>
                <td>{{ $b->tanggal_bayar?->format('d/m/Y') }}</td><td>{{ $b->tagihan->kode_tagihan }}</td><td>{{ $b->tagihan->kamar?->nomor_kamar }}</td>
                <td>{{ $b->tagihan->penghuni?->nama_penghuni }}</td><td>{{ ucfirst($b->metode_pembayaran) }}</td><td class="kanan">{{ rupiah($b->nominal) }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada pembayaran terverifikasi.</td></tr>
        @endforelse
        <tr><th colspan="5" class="kanan">TOTAL</th><th class="kanan">{{ rupiah($transaksi->sum('nominal')) }}</th></tr>
    </table>

    <p class="muted" style="margin-top:20px">Dicetak {{ now()->format('d/m/Y H:i') }} dari sistem KostFlow.</p>
</body>
</html>
