<x-layout title="Tema Taman Favorit — Siram Tumbuh">
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Tema Favorit'],
        ]" />

        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E2E5DC] pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#3E6250]">Koleksi Tersimpan</p>
                <h1 class="mt-1 font-heading text-3xl font-semibold text-[#26332C]">Tema Taman Favorit (Wishlist)</h1>
                <p class="mt-1.5 text-sm text-[#5A6860]">Daftar tema taman tropis yang Anda simpan. Bandingkan detailnya atau langsung jadwalkan survei lahan.</p>
            </div>
            <div class="flex flex-wrap gap-2.5">
                @if (count($themes) >= 2)
                    @php
                        $compareCodes = array_slice(array_column($themes, 'theme_code'), 0, 3);
                    @endphp
                    <x-button variant="outline" size="sm" :href="route('themes.compare', ['codes' => $compareCodes])">
                        Bandingkan Favorit
                    </x-button>
                @endif
                <x-button variant="primary" size="sm" :href="route('services.index')">Jelajahi 7 Tema Tropis</x-button>
            </div>
        </div>

        @if ($apiError)
            <x-alert variant="error">{{ $apiError }}</x-alert>
        @endif

        @if (empty($themes))
            <x-empty-state
                title="Belum Ada Tema Favorit"
                description="Simpan tema taman tropis yang Anda sukai dari halaman Katalog atau Detail Tema agar mudah dibandingkan sebelum memesan."
            >
                <x-button variant="primary" :href="route('services.index')">Lihat 7 Tema</x-button>
                <x-button variant="cta" :href="route('spk.index')">Simulasi SPK SAW</x-button>
            </x-empty-state>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($themes as $theme)
                    @php
                        $costMin = $theme['cost']['total_cost_min'] ?? null;
                        $costMax = $theme['cost']['total_cost_max'] ?? null;
                        $photo   = $api->themePhoto($theme['theme_code'] ?? null);
                    @endphp
                    <x-card padding="p-0 overflow-hidden" class="flex flex-col transition-colors hover:border-[#8FAE91]">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#ECF2EE]">
                            <img src="{{ $photo }}" alt="Tema {{ $theme['theme_name'] }}" loading="lazy" class="h-full w-full object-cover">
                            <span class="absolute left-3 top-3 rounded-full bg-[#244B3A]/90 px-2.5 py-1 font-mono text-[11px] font-semibold text-white">
                                {{ $theme['theme_code'] }}
                            </span>
                            <form method="POST" action="{{ route('wishlists.destroy', $theme['theme_code']) }}" class="absolute right-3 top-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-[#B91C1C] shadow-xs hover:bg-[#FEF2F2]">
                                    Hapus
                                </button>
                            </form>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <h2 class="font-heading text-lg font-semibold text-[#26332C]">{{ $theme['theme_name'] }}</h2>
                            <p class="mt-1.5 flex-1 text-sm text-[#5A6860] line-clamp-3">{{ $theme['description'] ?? '' }}</p>

                            @if ($costMin && $costMax)
                                <div class="mt-4 rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] px-3.5 py-2.5 text-xs font-semibold text-[#244B3A] tabular-nums">
                                    Rp {{ number_format((float) $costMin, 0, ',', '.') }} – Rp {{ number_format((float) $costMax, 0, ',', '.') }} / m²
                                </div>
                            @endif

                            <div class="mt-4 flex gap-2">
                                <x-button variant="outline" size="sm" :href="route('themes.show', $theme['theme_code'])" class="flex-1">Detail Tema</x-button>
                                <x-button variant="cta" size="sm" :href="route('booking.create', ['theme_code' => $theme['theme_code']])" class="flex-1">Booking</x-button>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
