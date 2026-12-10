<select {{ $attributes->merge(['class' => 'rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600']) }}>
    {{ $slot }}
</select>
