@props(['padding' => 'p-6', 'hover' => false])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#E2E5DC] bg-white shadow-[0_1px_2px_rgba(36,75,58,0.05)] ' . ($hover ? 'transition-all duration-200 hover:-translate-y-0.5 hover:border-[#8FAE91] hover:shadow-[0_8px_24px_rgba(36,75,58,0.08)] ' : '') . $padding]) }}>
    {{ $slot }}
</div>
