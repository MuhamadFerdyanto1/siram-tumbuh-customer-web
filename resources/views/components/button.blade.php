@props(['variant' => 'primary', 'size' => 'md', 'href' => null])

@php
    $variants = [
        'primary' => 'bg-[#244B3A] text-white hover:bg-[#1A382B] border border-transparent shadow-xs',
        'cta'     => 'bg-[#B45309] text-white hover:bg-[#92400E] border border-transparent shadow-xs',
        'outline' => 'bg-white text-[#244B3A] border border-[#244B3A]/30 hover:bg-[#F2EDE3]/60 hover:border-[#244B3A]',
        'ghost'   => 'bg-transparent text-[#244B3A] border border-transparent hover:bg-[#ECF2EE]',
        'danger'  => 'bg-white text-[#B91C1C] border border-[#FECACA] hover:bg-[#FEF2F2]',
    ];
    $sizes = [
        'sm' => 'px-3.5 py-2 text-xs',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3.5 text-sm',
    ];
    $cls = 'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition-colors duration-200 disabled:opacity-55 '
        . ($variants[$variant] ?? $variants['primary']) . ' '
        . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $cls]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $cls]) }}>{{ $slot }}</button>
@endif
