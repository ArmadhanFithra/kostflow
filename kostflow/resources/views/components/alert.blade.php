@props(['type' => 'success'])

<div role="{{ $type === 'error' ? 'alert' : 'status' }}"
     {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-lg border px-4 py-3 text-sm '.($type === 'error'
        ? 'border-red-200 bg-red-50 text-red-700'
        : 'border-green-200 bg-green-50 text-green-700')]) }}>
    <x-icon :name="$type === 'error' ? 'alert' : 'check'" class="mt-0.5 h-4 w-4 shrink-0" />
    <div>{{ $slot }}</div>
</div>
