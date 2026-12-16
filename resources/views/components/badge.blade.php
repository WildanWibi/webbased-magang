@props([
    'variant' => 'neutral',
    'mono' => false,
])

@php
    $styles = match ($variant) {
        'info' => 'border-steel/30 bg-steel-soft text-steel',
        'success' => 'border-[#166534]/30 bg-[#dcfce7] text-[#166534]',
        'warning' => 'border-[#92400e]/30 bg-[#fef3c7] text-[#92400e]',
        'danger' => 'border-[#9f1239]/30 bg-[#ffe4e6] text-[#9f1239]',
        default => 'border-hairline bg-paper text-muted',
    };
@endphp

<span {{ $attributes->class(['inline-block rounded-xs border px-2 py-0.5 text-xs font-semibold', 'font-mono' => $mono, $styles]) }}>
    {{ $slot }}
</span>
