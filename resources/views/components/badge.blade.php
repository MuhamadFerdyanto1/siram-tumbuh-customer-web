@props(['variant' => 'forest'])

@php
    $styles = [
        'forest'  => 'bg-[#ECF2EE] text-[#244B3A] border-[#D3E0D7]',
        'brand'   => 'bg-[#ECF2EE] text-[#244B3A] border-[#D3E0D7]',
        'sand'    => 'bg-[#F2EDE3] text-[#6B4E23] border-[#E4D7BE]',
        'cta'     => 'bg-[#FDF3E7] text-[#9A4408] border-[#F4D3AE]',
        'success' => 'bg-[#ECF6F1] text-[#1E6B4B] border-[#C6E4D4]',
        'warning' => 'bg-[#FDF5E8] text-[#9A5813] border-[#F0D6AE]',
        'danger'  => 'bg-[#FEF2F2] text-[#B91C1C] border-[#FECACA]',
        'neutral' => 'bg-[#F3F4F0] text-[#4C5951] border-[#E2E5DC]',
    ];
    $cls = $styles[$variant] ?? $styles['forest'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium tracking-tight whitespace-nowrap {$cls}"]) }}>
    {{ $slot }}
</span>
