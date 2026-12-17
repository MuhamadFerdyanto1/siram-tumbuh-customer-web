@props(['variant' => 'info'])

@php
    $styles = [
        'success' => 'bg-[#ECF6F1] border-[#C6E4D4] text-[#1A4D36]',
        'error'   => 'bg-[#FEF2F2] border-[#FECACA] text-[#991B1B]',
        'warning' => 'bg-[#FDF5E8] border-[#F0D6AE] text-[#854D0E]',
        'info'    => 'bg-[#EFF6FA] border-[#C5DFEE] text-[#1D5B79]',
    ];
    $cls = $styles[$variant] ?? $styles['info'];
@endphp

<div {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-xl border px-4 py-3 text-sm font-medium {$cls}"]) }} role="alert">
    <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        @if ($variant === 'success')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        @elseif ($variant === 'error')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z" />
        @else
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 1.8 18.5A1.5 1.5 0 0 0 3.1 20.7h17.8a1.5 1.5 0 0 0 1.3-2.2L13.7 3.9a1.5 1.5 0 0 0-2.6 0z" />
        @endif
    </svg>
    <div class="min-w-0 flex-1">{{ $slot }}</div>
</div>
