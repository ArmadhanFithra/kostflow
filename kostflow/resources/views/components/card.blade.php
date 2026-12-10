@props(['title' => null])

<section {{ $attributes->merge(['class' => 'min-w-0 rounded-2xl border border-slate-200 bg-white shadow-sm']) }}>
    @if ($title || isset($actions))
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
            <h2 class="text-lg font-semibold text-slate-900">{{ $title }}</h2>
            {{ $actions ?? '' }}
        </header>
    @endif
    {{ $slot }}
</section>
