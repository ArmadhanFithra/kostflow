@props(['inverse' => false])

{{-- Logo KostFlow seperti di Figma. Normal: kotak teal + rumah putih. inverse (di atas latar teal): kotak putih + rumah teal. --}}
<svg viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" {{ $attributes->merge(['class' => 'text-teal-600']) }}>
    <rect width="40" height="40" rx="10" fill="{{ $inverse ? '#fff' : 'currentColor' }}" />
    <path d="M10 19.5 20 11l10 8.5V29a1 1 0 0 1-1 1h-6v-6h-6v6h-6a1 1 0 0 1-1-1z" fill="{{ $inverse ? 'currentColor' : '#fff' }}" />
</svg>
