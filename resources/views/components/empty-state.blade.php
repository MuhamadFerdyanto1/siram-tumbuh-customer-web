@props(['title' => 'Belum Ada Data', 'description' => ''])

<x-card class="py-12 text-center">
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#ECF2EE] text-[#244B3A]">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21V9m0 0C12 5 8 3 4 4c0 4 2 8 8 5zm0 0c0-4 4-6 8-5 0 4-2 8-8 5z" />
        </svg>
    </div>
    <h2 class="mt-4 font-heading text-xl font-semibold text-[#26332C]">{{ $title }}</h2>
    @if ($description)
        <p class="mx-auto mt-2 max-w-md text-sm text-[#5A6860]">{{ $description }}</p>
    @endif
    @if (trim($slot) !== '')
        <div class="mt-6 flex flex-wrap justify-center gap-3">{{ $slot }}</div>
    @endif
</x-card>
