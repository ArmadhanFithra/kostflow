<?php

// Pengaturan khusus KostFlow. Ubah lewat .env tanpa menyentuh kode.
return [
    // Tanggal jatuh tempo tagihan bulanan (tanggal ke-N di bulan periode)
    'tanggal_jatuh_tempo' => (int) env('KOSTFLOW_TANGGAL_JATUH_TEMPO', 10),

    // Rekening tujuan transfer yang ditampilkan ke penghuni (Figma: Tagihan & Riwayat)
    'rekening' => [
        'bank' => env('KOSTFLOW_BANK', 'Bank Syariah Indonesia (BSI)'),
        'nomor' => env('KOSTFLOW_NOMOR_REKENING', '7123-4567-89'),
        'atas_nama' => env('KOSTFLOW_ATAS_NAMA', 'KostFlow Official'),
    ],
];
