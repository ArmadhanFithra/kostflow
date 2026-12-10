<x-app-layout>
    <x-slot name="title">Pengumuman</x-slot>
    <x-slot name="header">Pengumuman Kos</x-slot>
    <x-slot name="subtitle">Informasi terbaru dari pengelola kos untuk seluruh penghuni.</x-slot>

    <div class="mx-auto max-w-4xl space-y-5">
        @forelse ($daftarPengumuman as $p)
            <x-card class="p-6">
                <div class="flex items-start justify-between gap-4">
                    <p class="text-xs text-slate-400">Dipublikasikan: {{ $p->tanggal_publikasi?->translatedFormat('d F Y') }}</p>
                    @if ($p->tanggal_publikasi?->gt(now()->subDays(7)))
                        <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-bold uppercase text-teal-700">Baru</span>
                    @endif
                </div>
                <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $p->judul }}</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $p->isi_pengumuman }}</p>
                <p class="mt-5 border-t border-slate-100 pt-4 text-sm text-slate-400">Pengelola KostFlow</p>
            </x-card>
        @empty
            <x-card class="p-10 text-center text-slate-500">Belum ada pengumuman.</x-card>
        @endforelse
    </div>
</x-app-layout>
