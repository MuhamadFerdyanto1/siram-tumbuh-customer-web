<x-layout :title="($theme['theme_name'] ?? 'Detail Tema') . ' — Siram Tumbuh'">
    @php
        $cost      = $theme['cost'] ?? [];
        $profile   = $theme['profile'] ?? [];
        $plants    = is_array($theme['plants'] ?? null) ? $theme['plants'] : [];
        $schedules = is_array($theme['maintenance_schedule'] ?? null) ? $theme['maintenance_schedule'] : [];
        $areaLabel = !empty($theme['max_area'])
            ? number_format((float) $theme['min_area'], 0) . ' – ' . number_format((float) $theme['max_area'], 0) . ' m²'
            : '> ' . number_format((float) ($theme['min_area'] ?? 0), 0) . ' m²';
        $heroPhoto = $api->themePhoto($theme['theme_code'] ?? 'T01');
    @endphp

    <div class="mx-auto max-w-6xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Katalog & 7 Tema', 'url' => route('services.index')],
            ['label' => ($theme['theme_code'] ?? '') . ' — ' . ($theme['theme_name'] ?? 'Detail Tema')],
        ]" />

        {{-- Architectural Hero Banner --}}
        <section class="relative overflow-hidden rounded-3xl border border-[#E2E5DC] bg-[#244B3A] text-white">
            <img src="{{ $heroPhoto }}" alt="{{ $theme['theme_name'] }}" class="h-64 w-full object-cover opacity-40 sm:h-80">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1A382B]/95 via-[#244B3A]/60 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full bg-[#D9C5A1] px-3 py-0.5 text-xs font-bold text-[#26332C]">{{ $theme['theme_code'] }}</span>
                            <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-medium text-white backdrop-blur-xs">Bidang {{ ucfirst($theme['orientation'] ?? 'horizontal') }}</span>
                            <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-medium text-white backdrop-blur-xs">Luas Ideal {{ $areaLabel }}</span>
                            <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-medium text-white backdrop-blur-xs">Fungsi {{ $theme['primary_function'] ?? 'F1' }}</span>
                        </div>
                        <h1 class="mt-3 font-heading text-3xl font-semibold sm:text-4xl">{{ $theme['theme_name'] }}</h1>
                        <p class="mt-2 text-sm text-[#DDE7E1] sm:text-base">{{ $theme['design_character'] ?? $theme['description'] }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        @if (session()->has('customer_user'))
                            @if (!empty($isSaved))
                                <form method="POST" action="{{ route('wishlists.destroy', $theme['theme_code']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-4 py-2.5 text-xs font-semibold text-[#B91C1C]">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21s-7-4.5-9.5-8.5C.5 9 2.5 5 6.5 5c2 0 3.7 1 5.5 3 1.8-2 3.5-3 5.5-3 4 0 6 4 4 7.5C19 16.5 12 21 12 21z"/></svg>
                                        Tersimpan
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('wishlists.store') }}">
                                    @csrf
                                    <input type="hidden" name="theme_code" value="{{ $theme['theme_code'] }}">
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-white/40 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur-xs hover:bg-white/20">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.5-9.5-8.5C.5 9 2.5 5 6.5 5c2 0 3.7 1 5.5 3 1.8-2 3.5-3 5.5-3 4 0 6 4 4 7.5C19 16.5 12 21 12 21z"/></svg>
                                        Simpan Favorit
                                    </button>
                                </form>
                            @endif
                        @endif
                        <x-button :href="route('themes.compare', ['codes' => $theme['theme_code']])" variant="outline" size="sm" class="!border-white/40 !bg-white/10 !text-white hover:!bg-white/20">Bandingkan</x-button>
                        <x-button :href="route('booking.create', ['theme_code' => $theme['theme_code']])" variant="cta" size="sm">Pesan Tema Ini</x-button>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2-Column Editorial Detail --}}
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-8">
                <x-card class="space-y-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Adaptasi Lokal</p>
                        <h2 class="mt-1 font-heading text-xl font-semibold text-[#26332C]">Kesesuaian Iklim &amp; Lahan Gambut Pontianak</h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#5A6860]">{{ $theme['suitability_reason'] ?? '-' }}</p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-[#D3E0D7] bg-[#ECF2EE]/70 p-4">
                            <h3 class="text-xs font-semibold uppercase tracking-wide text-[#244B3A]">Keunggulan Utama</h3>
                            <p class="mt-1.5 text-sm font-medium text-[#26332C]">{{ $theme['key_advantage'] ?? '-' }}</p>
                        </div>
                        <div class="rounded-2xl border border-[#E4D7BE] bg-[#F2EDE3]/70 p-4">
                            <h3 class="text-xs font-semibold uppercase tracking-wide text-[#6B4E23]">Catatan / Keterbatasan</h3>
                            <p class="mt-1.5 text-sm font-medium text-[#26332C]">{{ $theme['key_limitation'] ?? '-' }}</p>
                        </div>
                    </div>

                    <div>
                        <h2 class="font-heading text-xl font-semibold text-[#26332C]">Standar Hardscape &amp; Drainase</h2>
                        <pre class="mt-2.5 whitespace-pre-line font-sans text-sm leading-relaxed text-[#5A6860]">{{ $theme['hardscape_drainage'] ?? '-' }}</pre>
                    </div>
                </x-card>
            </div>

            <aside class="space-y-6 lg:col-span-4">
                <x-card>
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Estimasi Biaya</p>
                    @if (!empty($cost))
                        <p class="mt-1.5 font-heading text-2xl font-semibold text-[#244B3A]">
                            Rp {{ number_format((float) ($cost['total_cost_min'] ?? 0), 0, ',', '.') }} – Rp {{ number_format((float) ($cost['total_cost_max'] ?? 0), 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-[#5A6860]">per m² (estimasi perencanaan awal)</p>

                        <dl class="mt-4 space-y-2.5 border-t border-[#E2E5DC] pt-4 text-xs">
                            <div class="flex justify-between gap-2">
                                <dt class="text-[#5A6860]">Media Tanam &amp; Tanah</dt>
                                <dd class="font-semibold text-[#26332C]">Rp {{ number_format((float) $cost['soil_cost_min'], 0, ',', '.') }} – {{ number_format((float) $cost['soil_cost_max'], 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-[#5A6860]">Bibit &amp; Tanaman</dt>
                                <dd class="font-semibold text-[#26332C]">Rp {{ number_format((float) $cost['plant_cost_min'], 0, ',', '.') }} – {{ number_format((float) $cost['plant_cost_max'], 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-[#5A6860]">Hardscape &amp; Drainase</dt>
                                <dd class="font-semibold text-[#26332C]">Rp {{ number_format((float) $cost['hardscape_cost_min'], 0, ',', '.') }} – {{ number_format((float) $cost['hardscape_cost_max'], 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-[#5A6860]">Jasa Pengerjaan</dt>
                                <dd class="font-semibold text-[#26332C]">Rp {{ number_format((float) $cost['labor_cost_min'], 0, ',', '.') }} – {{ number_format((float) $cost['labor_cost_max'], 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                        <div class="mt-5 flex flex-col gap-2">
                            <x-button :href="route('spk.index')" variant="primary" size="sm" class="w-full">Simulasikan Luas Lahan Anda</x-button>
                            <x-button :href="route('booking.create', ['theme_code' => $theme['theme_code']])" variant="cta" size="sm" class="w-full">Booking Survei Lokasi</x-button>
                        </div>
                        @if (!empty($cost['price_source']))
                            <p class="mt-4 border-t border-[#E2E5DC] pt-3 text-[11px] text-[#5A6860]">
                                Sumber: {{ $cost['price_source'] }} ({{ $cost['price_updated_at'] ?? '' }})
                            </p>
                        @endif
                    @endif
                </x-card>

                <x-card>
                    <h2 class="font-heading text-lg font-semibold text-[#26332C]">Cahaya &amp; Jadwal Perawatan</h2>
                    <p class="mt-2 text-xs text-[#5A6860]"><strong class="text-[#26332C]">Pencahayaan:</strong> {{ $theme['lighting_requirement'] ?? '-' }}</p>
                    <p class="mt-1 text-xs text-[#5A6860]"><strong class="text-[#26332C]">Estimasi Waktu:</strong> {{ $theme['maintenance_effort'] ?? '-' }}</p>
                    @if (!empty($schedules))
                        <ul class="mt-4 space-y-2 border-t border-[#E2E5DC] pt-3 text-xs">
                            @foreach ($schedules as $s)
                                <li class="flex justify-between gap-2">
                                    <span class="font-semibold text-[#26332C]">{{ $s['kegiatan'] ?? '' }}</span>
                                    <span class="text-right text-[#5A6860]">{{ $s['frekuensi'] ?? '' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </x-card>
            </aside>
        </div>

        {{-- 6 Tanaman Rekomendasi (Detail Lengkap) --}}
        <section>
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Kurasi Botani</p>
                    <h2 class="mt-1 font-heading text-2xl font-semibold text-[#26332C]">Rekomendasi Tanaman Utama ({{ count($plants) }} Spesies)</h2>
                </div>
                <a href="{{ route('themes.compare', ['codes' => $theme['theme_code']]) }}" class="text-xs font-semibold text-[#244B3A] hover:underline">Bandingkan dengan tema lain &rarr;</a>
            </div>
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($plants as $plant)
                    @php $plantPhoto = $api->mediaUrl($plant['photo_url'] ?? null); @endphp
                    <x-card padding="p-0 overflow-hidden flex flex-col" :hover="true">
                        @if ($plantPhoto)
                            <img src="{{ $plantPhoto }}" alt="{{ $plant['local_name'] }}" class="h-36 w-full object-cover" loading="lazy">
                        @endif
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="font-heading text-base font-semibold text-[#26332C]">{{ $plant['local_name'] }}</h3>
                                    <p class="text-xs italic text-[#3E6250]">{{ $plant['scientific_name'] }}</p>
                                </div>
                                @if (!empty($plant['estimated_price']))
                                    <x-badge variant="sand">~Rp {{ number_format((float) $plant['estimated_price'], 0, ',', '.') }}</x-badge>
                                @endif
                            </div>

                            @if (!empty($plant['description']))
                                <p class="mt-2.5 text-xs leading-relaxed text-[#5A6860]">{{ $plant['description'] }}</p>
                            @endif

                            <dl class="mt-3 space-y-1.5 border-t border-[#E2E5DC] pt-3 text-xs">
                                @if (!empty($plant['light_need']))
                                    <div class="flex justify-between gap-2"><dt class="text-[#5A6860]">Cahaya</dt><dd class="text-right font-medium text-[#26332C]">{{ $plant['light_need'] }}</dd></div>
                                @endif
                                @if (!empty($plant['water_need']))
                                    <div class="flex justify-between gap-2"><dt class="text-[#5A6860]">Air</dt><dd class="text-right font-medium text-[#26332C]">{{ $plant['water_need'] }}</dd></div>
                                @endif
                                @if (!empty($plant['maintenance_level']))
                                    <div class="flex justify-between gap-2"><dt class="text-[#5A6860]">Perawatan</dt><dd class="text-right font-medium text-[#26332C]">{{ $plant['maintenance_level'] }}</dd></div>
                                @endif
                                @if (!empty($plant['growth_character']))
                                    <div><dt class="text-[#5A6860]">Pertumbuhan:</dt><dd class="font-medium text-[#26332C]">{{ $plant['growth_character'] }}</dd></div>
                                @endif
                            </dl>

                            @if (!empty($plant['pontianak_suitability']))
                                <div class="mt-3 rounded-xl bg-[#ECF2EE]/75 p-3 text-[11px] leading-relaxed text-[#244B3A]">
                                    <strong>Adaptasi Pontianak:</strong> {{ $plant['pontianak_suitability'] }}
                                </div>
                            @endif

                            @if (!empty($plant['planting_treatment']))
                                <p class="mt-2.5 text-[11px] text-[#5A6860]"><strong>Perlakuan:</strong> {{ $plant['planting_treatment'] }}</p>
                            @endif
                        </div>
                    </x-card>
                @endforeach
            </div>
        </section>
    </div>

    <script>
        try {
            const entry = {
                code: @json($theme['theme_code'] ?? ''),
                name: @json($theme['theme_name'] ?? ''),
                url: @json(route('themes.show', $theme['theme_code'] ?? 'T01'))
            };
            let list = JSON.parse(localStorage.getItem('siram_recent_themes') || '[]');
            list = [entry, ...list.filter(i => i.code !== entry.code)].slice(0, 4);
            localStorage.setItem('siram_recent_themes', JSON.stringify(list));
        } catch (_) {}
    </script>
</x-layout>
