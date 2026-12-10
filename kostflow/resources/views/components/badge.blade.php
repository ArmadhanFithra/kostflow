@props(['status'])

@php
    // Warna sesuai "Semantic Status Badges" di style guide Figma.
    $warna = match ($status) {
        'lunas', 'disetujui', 'selesai', 'aktif', 'normal' => 'border-green-200 bg-green-50 text-green-700',
        'terisi' => 'border-teal-200 bg-teal-50 text-teal-700',
        'menunggu_verifikasi', 'menunggu', 'sedang_diproses', 'belum_bayar' => 'border-amber-200 bg-amber-50 text-amber-700',
        'cicilan' => 'border-blue-200 bg-blue-50 text-blue-700',
        'tertunggak', 'ditolak', 'terblokir' => 'border-red-200 bg-red-50 text-red-700',
        default => 'border-slate-200 bg-slate-50 text-slate-600', // kosong, nonaktif
    };
    $label = match ($status) {
        'belum_bayar' => 'Belum Lunas',
        'sedang_diproses' => 'Sedang Diproses',
        default => Str::of($status)->replace('_', ' ')->title(),
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium whitespace-nowrap $warna"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $slot->isEmpty() ? $label : $slot }}
</span>
