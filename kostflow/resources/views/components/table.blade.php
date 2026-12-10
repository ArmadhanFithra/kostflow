{{-- Pemakaian: <x-table><x-slot name="head"><th>..</th></x-slot> <tr><td>..</td></tr> </x-table> --}}
<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }}>
    <table class="min-w-full text-sm">
        <thead class="border-y border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 [&_th]:px-6 [&_th]:py-3">
            <tr>{{ $head }}</tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700 [&_td]:px-6 [&_td]:py-4">
            {{ $slot }}
        </tbody>
    </table>
</div>
