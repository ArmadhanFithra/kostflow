<?php

// Format angka ke Rupiah tanpa ekstensi intl: rupiah(550000) → "Rp 550.000"
function rupiah(int|float|string|null $nilai): string
{
    return 'Rp '.number_format((float) $nilai, 0, ',', '.');
}

// "2026-10" → "Oktober 2026"
function nama_periode(string $periode): string
{
    return \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $periode.'-01')->locale('id')->translatedFormat('F Y');
}
