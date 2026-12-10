<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kwitansi {{ $tagihan->kode_tagihan }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0f172a; }
        h1 { color: #0d9488; margin: 0; font-size: 22px; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        td, th { padding: 8px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .kanan { text-align: right; }
        .lunas { display: inline-block; border: 2px solid #16a34a; color: #16a34a; padding: 4px 12px; font-weight: bold; }
    </style>
</head>
<body>
    <table style="margin-top:0">
        <tr>
            <td style="border:0"><h1>KostFlow</h1><span class="muted">Kwitansi Pembayaran Sewa Kos</span></td>
            <td style="border:0" class="kanan"><span class="lunas">LUNAS</span></td>
        </tr>
    </table>

    <table>
        <tr><td class="muted">No. Invoice</td><td>{{ $tagihan->kode_tagihan }}</td></tr>
        <tr><td class="muted">Diterima dari</td><td>{{ $tagihan->penghuni?->nama_penghuni }}</td></tr>
        <tr><td class="muted">Kamar</td><td>{{ $tagihan->kamar?->nomor_kamar }}</td></tr>
        <tr><td class="muted">Periode</td><td>{{ nama_periode($tagihan->periode) }}</td></tr>
    </table>

    <table>
        <tr><th>Rincian</th><th class="kanan">Jumlah</th></tr>
        <tr><td>Sewa kamar</td><td class="kanan">{{ rupiah($tagihan->nominal_tagihan) }}</td></tr>
        <tr><td>Biaya utilitas</td><td class="kanan">{{ rupiah($tagihan->biaya_utility) }}</td></tr>
        <tr><th>Total</th><th class="kanan">{{ rupiah($tagihan->total_tagihan) }}</th></tr>
    </table>

    <table>
        <tr><th>Tanggal Bayar</th><th>Metode</th><th class="kanan">Nominal</th></tr>
        @foreach ($tagihan->pembayaran as $b)
            <tr><td>{{ $b->tanggal_bayar?->format('d/m/Y H:i') }}</td><td>{{ ucfirst($b->metode_pembayaran) }}</td><td class="kanan">{{ rupiah($b->nominal) }}</td></tr>
        @endforeach
    </table>

    <p class="muted" style="margin-top:24px">Dicetak {{ now()->format('d/m/Y H:i') }}. Kwitansi ini dibuat otomatis oleh sistem KostFlow.</p>
</body>
</html>
