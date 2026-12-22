<x-layout title="Siram Tumbuh — Studio Lanskap &amp; Taman Tropis Pontianak">
    {{-- Editorial Architectural Hero --}}
    <section class="border-b border-[#E2E5DC] bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8 lg:py-20">
            <div class="lg:col-span-6 space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-[#D3E0D7] bg-[#ECF2EE] px-3.5 py-1 text-xs font-semibold tracking-wide text-[#244B3A]">
                    Mitra Rizki &middot; Arsitektur Lanskap Pontianak
                </span>
                <h1 class="font-heading text-3xl font-semibold leading-[1.14] tracking-tight text-[#26332C] sm:text-5xl">
                    Taman Tropis yang Dirancang untuk Iklim &amp; Lahan Pontianak
                </h1>
                <p class="max-w-xl text-base leading-relaxed text-[#5A6860]">
                    Dari konsep taman tropis adaptif tanah gambut hingga vertical garden dan kolam hias. Temukan tema paling sesuai dengan lahan dan anggaran Anda melalui simulasi SPK SAW transparan.
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <x-button :href="route('spk.index')" variant="cta" size="lg">
                        Mulai Simulasi SPK SAW
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </x-button>
                    <x-button :href="route('services.index')" variant="outline" size="lg">
                        Lihat Katalog &amp; 7 Tema
                    </x-button>
                </div>

                <dl class="grid grid-cols-3 gap-4 border-t border-[#E2E5DC] pt-6">
                    <div>
                        <dt class="text-xs font-medium text-[#5A6860]">Tema Tropis</dt>
                        <dd class="mt-1 font-heading text-2xl font-semibold text-[#244B3A]">7 Konsep</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#5A6860]">Tanaman Adaptif</dt>
                        <dd class="mt-1 font-heading text-2xl font-semibold text-[#244B3A]">42 Spesies</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#5A6860]">Progres Proyek</dt>
                        <dd class="mt-1 font-heading text-2xl font-semibold text-[#244B3A]">Real-Time</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-6">
                <div class="relative overflow-hidden rounded-3xl border border-[#E2E5DC] bg-[#F2EDE3]">
                    <img
                        src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=1200&auto=format&fit=crop"
                        alt="Taman tropis minimalis dengan vegetasi berlapis dan jalur batu alam"
                        class="aspect-[4/3] w-full object-cover"
                    >
                    <div class="absolute inset-x-4 bottom-4 rounded-2xl border border-white/60 bg-white/92 p-4 backdrop-blur-md">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Formula Media Lahan Gambut</p>
                                <p class="mt-0.5 text-sm font-semibold text-[#26332C]">Estimasi RAB Terukur &amp; Persetujuan Desain 2D Digital</p>
                            </div>
                            <x-badge variant="sand">Perwali Pontianak Ref.</x-badge>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl space-y-16 px-4 py-12 sm:px-6 lg:space-y-20 lg:px-8 lg:py-16">
        @if ($apiOffline)
            <x-alert variant="warning">
                Server API backend CodeIgniter 4 belum aktif di <code>{{ config('siram.api_url') }}</code>. Jalankan <code>php spark serve</code> di proyek <code>siram_tumbuh_web</code> agar seluruh data tampil langsung.
            </x-alert>
        @endif

        {{-- 4 Kategori Layanan Utama --}}
        <section aria-labelledby="categories-heading">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Layanan Kami</p>
                    <h2 id="categories-heading" class="mt-1 font-heading text-2xl font-semibold text-[#26332C] sm:text-3xl">Solusi Lengkap Ruang Hijau Hunian &amp; Komersial</h2>
                </div>
                <a href="{{ route('services.index') }}" class="text-sm font-semibold text-[#244B3A] hover:underline">Jelajahi semua layanan &rarr;</a>
            </div>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $pillars = [
                        ['title' => 'Pembuatan & Perawatan Taman', 'desc' => 'Desain 2D, persiapan bedengan adaptif gambut, penanaman, dan pemeliharaan berkala.', 'cat' => 'Pembuatan & Perawatan Taman'],
                        ['title' => 'Vertical Garden', 'desc' => 'Optimalisasi dinding rumah dan kafe dengan modul HDPE, waterproofing, dan irigasi tetes.', 'cat' => 'Vertical Garden'],
                        ['title' => 'Kolam Hias & Relief', 'desc' => 'Kolam koi minimalis kedap air dengan filtrasi biologis dan tanaman akuatik tropis.', 'cat' => 'Pembuatan Kolam'],
                        ['title' => 'Rental & Tanaman Hias', 'desc' => 'Penyediaan 42+ tanaman tropis adaptif Pontianak dan dekorasi hijau untuk acara.', 'cat' => 'Penataan & Rental Tanaman'],
                    ];
                @endphp
                @foreach ($pillars as $pillar)
                    <a href="{{ route('services.index', ['category' => $pillar['cat']]) }}" class="group rounded-2xl border border-[#E2E5DC] bg-white p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-[#8FAE91] hover:shadow-[0_8px_24px_rgba(36,75,58,0.08)]">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#ECF2EE] text-[#244B3A] transition-colors group-hover:bg-[#244B3A] group-hover:text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21V9m0 0C12 5 8 3 4 4c0 4 2 8 8 5zm0 0c0-4 4-6 8-5 0 4-2 8-8 5z" />
                            </svg>
                        </span>
                        <h3 class="mt-4 font-heading text-lg font-semibold text-[#26332C]">{{ $pillar['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#5A6860]">{{ $pillar['desc'] }}</p>
                        <span class="mt-4 inline-block text-xs font-semibold text-[#244B3A]">Lihat paket &rarr;</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Banner Promo Aktif --}}
        @if (!empty($promos))
            <section aria-labelledby="promo-heading">
                <div class="rounded-3xl border border-[#E4D7BE] bg-[#F2EDE3] p-6 sm:p-8">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#9A4408]">Penawaran Terbatas</p>
                            <h2 id="promo-heading" class="mt-1 font-heading text-2xl font-semibold text-[#26332C]">Promo Spesial Mitra Rizki</h2>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($promos as $promo)
                            <x-card padding="p-0 overflow-hidden flex flex-col" :hover="true">
                                @if (!empty($promo['image_url']))
                                    <img src="{{ $api->mediaUrl($promo['image_url']) }}" alt="{{ $promo['title'] ?? 'Promo' }}" class="h-44 w-full object-cover" loading="lazy">
                                @endif
                                <div class="flex flex-1 flex-col p-5">
                                    <h3 class="font-heading text-lg font-semibold text-[#26332C]">{{ $promo['title'] ?? 'Promo' }}</h3>
                                    <p class="mt-2 flex-1 text-sm text-[#5A6860]">{{ $promo['description'] ?? '' }}</p>
                                    <a href="{{ route('booking.create') }}" class="mt-4 inline-flex items-center text-sm font-semibold text-[#B45309] hover:text-[#92400E]">
                                        {{ $promo['cta_label'] ?: 'Gunakan Promo' }} &rarr;
                                    </a>
                                </div>
                            </x-card>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- 7 Tema Taman Tropis Pontianak --}}
        <section aria-labelledby="themes-heading">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Konsep Kurasi SPK SAW</p>
                    <h2 id="themes-heading" class="mt-1 font-heading text-2xl font-semibold text-[#26332C] sm:text-3xl">7 Tema Taman Tropis Pontianak</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-button :href="route('themes.compare')" variant="outline" size="sm">Bandingkan Tema</x-button>
                    <x-button :href="route('spk.index')" variant="primary" size="sm">Bantu Pilih via SPK</x-button>
                </div>
            </div>

            @if (!empty($themes))
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($themes as $theme)
                        @php
                            $costMin   = $theme['cost']['total_cost_min'] ?? null;
                            $costMax   = $theme['cost']['total_cost_max'] ?? null;
                            $areaLabel = !empty($theme['max_area'])
                                ? number_format((float) $theme['min_area'], 0) . '–' . number_format((float) $theme['max_area'], 0) . ' m²'
                                : '> ' . number_format((float) ($theme['min_area'] ?? 0), 0) . ' m²';
                            $isFav = in_array(strtoupper((string) ($theme['theme_code'] ?? '')), $savedThemeCodes ?? [], true);
                        @endphp
                        <x-card padding="p-0 overflow-hidden flex flex-col" :hover="true">
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#E7EAE2]">
                                <img src="{{ $api->themePhoto($theme['theme_code'] ?? 'T01') }}" alt="{{ $theme['theme_name'] }}" class="h-full w-full object-cover transition-transform duration-300 hover:scale-[1.03]" loading="lazy">
                                <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                    <span class="rounded-full bg-[#244B3A]/90 px-2.5 py-0.5 text-xs font-semibold text-white backdrop-blur-xs">{{ $theme['theme_code'] }}</span>
                                    <span class="rounded-full bg-white/92 px-2.5 py-0.5 text-xs font-medium text-[#26332C] backdrop-blur-xs">{{ ucfirst($theme['orientation'] ?? 'horizontal') }} &middot; {{ $areaLabel }}</span>
                                </div>
                                @if (session()->has('customer_user'))
                                    <div class="absolute top-3 right-3">
                                        @if ($isFav)
                                            <form method="POST" action="{{ route('wishlists.destroy', $theme['theme_code']) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/92 text-[#B91C1C] shadow-xs hover:bg-white" aria-label="Hapus {{ $theme['theme_name'] }} dari favorit">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21s-7-4.5-9.5-8.5C.5 9 2.5 5 6.5 5c2 0 3.7 1 5.5 3 1.8-2 3.5-3 5.5-3 4 0 6 4 4 7.5C19 16.5 12 21 12 21z"/></svg>
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('wishlists.store') }}">
                                                @csrf
                                                <input type="hidden" name="theme_code" value="{{ $theme['theme_code'] }}">
                                                <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/92 text-[#26332C] shadow-xs hover:bg-white hover:text-[#244B3A]" aria-label="Simpan {{ $theme['theme_name'] }} ke favorit">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.5-9.5-8.5C.5 9 2.5 5 6.5 5c2 0 3.7 1 5.5 3 1.8-2 3.5-3 5.5-3 4 0 6 4 4 7.5C19 16.5 12 21 12 21z"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-6">
                                <h3 class="font-heading text-lg font-semibold text-[#26332C]">{{ $theme['theme_name'] }}</h3>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-[#5A6860]">{{ $theme['description'] }}</p>

                                @if ($costMin && $costMax)
                                    <div class="mt-4 rounded-xl bg-[#F7F8F4] px-3.5 py-2.5 border border-[#E2E5DC]">
                                        <span class="block text-[11px] font-medium text-[#5A6860]">Estimasi RAB / m²</span>
                                        <span class="text-sm font-bold text-[#244B3A]">
                                            Rp {{ number_format((float) $costMin, 0, ',', '.') }} – Rp {{ number_format((float) $costMax, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endif

                                <div class="mt-5 grid grid-cols-2 gap-2.5">
                                    <x-button :href="route('themes.show', $theme['theme_code'])" variant="outline" size="sm">Detail &amp; Tanaman</x-button>
                                    <x-button :href="route('booking.create', ['theme_code' => $theme['theme_code']])" variant="primary" size="sm">Pesan Tema</x-button>
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Katalog 7 Tema Belum Dimuat" description="Aktifkan backend REST API CodeIgniter 4 untuk menampilkan 7 tema taman tropis Pontianak." class="mt-6" />
            @endif
        </section>

        {{-- Paket Layanan Populer --}}
        @if (!empty($packages))
            <section aria-labelledby="packages-heading">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Paket Siap Pesan</p>
                        <h2 id="packages-heading" class="mt-1 font-heading text-2xl font-semibold text-[#26332C] sm:text-3xl">Paket Layanan Populer</h2>
                    </div>
                    <a href="{{ route('services.index') }}" class="text-sm font-semibold text-[#244B3A] hover:underline">Lihat seluruh paket &rarr;</a>
                </div>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($packages as $pkg)
                        <x-card padding="p-0 overflow-hidden flex flex-col" :hover="true">
                            @if (!empty($pkg['image_url']))
                                <img src="{{ $api->mediaUrl($pkg['image_url']) }}" alt="{{ $pkg['name'] ?? 'Paket' }}" class="aspect-[16/10] w-full object-cover" loading="lazy">
                            @endif
                            <div class="flex flex-1 flex-col p-6">
                                @if (!empty($pkg['category']))
                                    <x-badge variant="sand" class="w-fit">{{ $pkg['category'] }}</x-badge>
                                @endif
                                <h3 class="mt-3 font-heading text-lg font-semibold text-[#26332C]">{{ $pkg['name'] ?? '' }}</h3>
                                <p class="mt-1.5 flex-1 text-sm text-[#5A6860]">{{ $pkg['description'] ?? '' }}</p>
                                <div class="mt-5 flex items-center justify-between border-t border-[#E2E5DC] pt-4">
                                    <div>
                                        <span class="block text-[11px] text-[#5A6860]">Mulai dari</span>
                                        <span class="text-base font-bold text-[#244B3A]">Rp {{ number_format((float) ($pkg['price'] ?? 0), 0, ',', '.') }}</span>
                                    </div>
                                    <x-button :href="route('booking.create', ['package_id' => $pkg['id'] ?? ''])" variant="primary" size="sm">Pesan</x-button>
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Galeri Portofolio Lapangan (Instagram & TikTok Mitra Rizki) --}}
        @if (!empty($testimonials))
            <section aria-labelledby="testi-heading">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Portofolio Aktual &middot; Instagram &amp; TikTok</p>
                        <h2 id="testi-heading" class="mt-1 font-heading text-2xl font-semibold text-[#26332C] sm:text-3xl">Hasil Pengerjaan Mitra Rizki</h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                        <a href="https://www.instagram.com/mitra_rizki?evlk=MW44dm5zaTdyY2pxaw==" target="_blank" rel="noopener noreferrer" class="rounded-full border border-[#E2E5DC] bg-white px-3.5 py-1.5 text-[#244B3A] transition-colors hover:border-[#8FAE91] hover:bg-[#ECF2EE]">Instagram @mitra_rizki &#8599;</a>
                        <a href="https://www.tiktok.com/@tukang_taman_pontianak?_r=1&amp;_t=ZS-9CJevi2vOho" target="_blank" rel="noopener noreferrer" class="rounded-full border border-[#E2E5DC] bg-white px-3.5 py-1.5 text-[#244B3A] transition-colors hover:border-[#8FAE91] hover:bg-[#ECF2EE]">TikTok @tukang_taman_pontianak &#8599;</a>
                        <a href="https://wa.me/62895618164691" target="_blank" rel="noopener noreferrer" class="rounded-full bg-[#244B3A] px-3.5 py-1.5 text-white transition-colors hover:bg-[#1A382B]">WhatsApp +62 895-6181-64691 &#8599;</a>
                    </div>
                </div>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testi)
                        @php
                            $socialUrl = trim((string) ($testi['ig_url'] ?? ''));
                            $embedUrl  = trim((string) ($testi['embed_url'] ?? ''));
                            $lowerUrl  = strtolower($socialUrl);
                            $isTikTok  = str_contains($lowerUrl, 'tiktok.com');
                            $isIg      = str_contains($lowerUrl, 'instagram.com') || str_contains($lowerUrl, 'instagr.am');
                            $platformLabel = $isTikTok ? 'TikTok' : ($isIg ? 'Instagram' : 'Portofolio');
                            $platformBadge = $isTikTok
                                ? 'bg-[#111827]/90 text-white'
                                : ($isIg ? 'bg-gradient-to-r from-[#C13584] to-[#E1306C] text-white' : 'bg-[#244B3A]/90 text-white');
                            $ctaText = $isTikTok ? 'Tonton di TikTok' : ($isIg ? 'Lihat di Instagram' : 'Lihat Dokumentasi');
                            $rawThumb = trim((string) ($testi['thumbnail_url'] ?? ''));
                            $thumbSrc = $rawThumb === ''
                                ? null
                                : (str_starts_with($rawThumb, '/images/') ? asset(ltrim($rawThumb, '/')) : $api->mediaUrl($rawThumb));
                        @endphp
                        <x-card padding="p-0 overflow-hidden flex flex-col" :hover="true">
                            @if ($embedUrl !== '')
                                <div class="relative h-[520px] w-full overflow-hidden bg-[#E7EAE2]">
                                    <iframe
                                        src="{{ $embedUrl }}"
                                        title="{{ $testi['title'] ?? 'Video Portofolio Mitra Rizki' }}"
                                        class="h-full w-full border-0"
                                        loading="lazy"
                                        allow="encrypted-media; picture-in-picture; fullscreen; web-share"
                                        allowfullscreen
                                        referrerpolicy="strict-origin-when-cross-origin"
                                    ></iframe>
                                </div>
                            @else
                                <div class="relative aspect-[4/3] w-full overflow-hidden bg-[#E7EAE2]">
                                    @if ($socialUrl !== '')
                                        <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer" class="group block h-full w-full">
                                            @if ($thumbSrc)
                                                <img src="{{ $thumbSrc }}" alt="{{ $testi['title'] ?? 'Portofolio' }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.04]" loading="lazy">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center bg-[#244B3A]/10 text-xs font-semibold text-[#244B3A]">{{ $platformLabel }} Mitra Rizki</div>
                                            @endif
                                            <span class="absolute left-3 top-3 rounded-full px-2.5 py-0.5 text-[11px] font-semibold shadow-xs {{ $platformBadge }}">{{ $platformLabel }}</span>
                                        </a>
                                    @elseif ($thumbSrc)
                                        <img src="{{ $thumbSrc }}" alt="{{ $testi['title'] ?? 'Portofolio' }}" class="h-full w-full object-cover" loading="lazy">
                                    @endif
                                </div>
                            @endif
                            <div class="flex flex-1 flex-col p-4">
                                <h3 class="flex-1 font-heading text-sm font-semibold text-[#26332C]">{{ $testi['title'] ?? 'Proyek Taman' }}</h3>
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                    @if ($embedUrl !== '')
                                        <button
                                            type="button"
                                            data-portfolio-trigger
                                            data-embed-url="{{ $focusUrl ?? $embedUrl }}"
                                            data-social-url="{{ $socialUrl }}"
                                            data-title="{{ $testi['title'] ?? 'Video Portofolio Mitra Rizki' }}"
                                            data-platform="{{ $platformLabel }}"
                                            data-cta="{{ $ctaText }}"
                                            class="text-xs font-semibold text-[#244B3A] hover:underline"
                                        >Putar Fokus</button>
                                    @endif
                                    @if ($socialUrl !== '')
                                        <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-medium text-[#5A6860] hover:text-[#244B3A] hover:underline">
                                            <span>{{ $ctaText }}</span>
                                            <span aria-hidden="true">&#8599;</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>

                {{-- Mode Fokus Video Portofolio --}}
                <dialog id="portfolio-focus-modal" class="m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-3xl border border-white/15 bg-[#16221C] p-0 text-white shadow-2xl">
                    <div class="flex items-center justify-between gap-3 border-b border-white/10 px-5 py-3.5">
                        <div class="min-w-0">
                            <p id="portfolio-modal-platform" class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#D9C5A1]">Portofolio</p>
                            <h3 id="portfolio-modal-title" class="truncate font-heading text-sm font-semibold text-white">Video Portofolio</h3>
                        </div>
                        <button type="button" id="portfolio-modal-close" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-white transition-colors hover:bg-white/20" aria-label="Tutup mode fokus">
                            &#10005;
                        </button>
                    </div>
                    <div class="bg-black">
                        <iframe
                            id="portfolio-modal-frame"
                            src="about:blank"
                            title="Pemutar Video Portofolio Mitra Rizki"
                            class="h-[70vh] max-h-[580px] min-h-[420px] w-full border-0"
                            allow="autoplay; encrypted-media; picture-in-picture; fullscreen; web-share"
                            allowfullscreen
                            referrerpolicy="strict-origin-when-cross-origin"
                        ></iframe>
                    </div>
                    <div class="flex items-center justify-between gap-3 border-t border-white/10 px-5 py-3 text-xs">
                        <span class="text-[#C5D4CB]">Tekan ESC atau klik luar area untuk tutup</span>
                        <a id="portfolio-modal-link" href="#" target="_blank" rel="noopener noreferrer" class="shrink-0 font-semibold text-[#D9C5A1] hover:underline">Buka Asli &#8599;</a>
                    </div>
                </dialog>

                <script>
                    (function () {
                        const modal = document.getElementById('portfolio-focus-modal');
                        const frame = document.getElementById('portfolio-modal-frame');
                        const titleEl = document.getElementById('portfolio-modal-title');
                        const platformEl = document.getElementById('portfolio-modal-platform');
                        const linkEl = document.getElementById('portfolio-modal-link');
                        const closeBtn = document.getElementById('portfolio-modal-close');
                        if (!modal || !frame) return;

                        const stopVideo = () => { frame.src = 'about:blank'; };

                        document.querySelectorAll('[data-portfolio-trigger]').forEach((btn) => {
                            btn.addEventListener('click', () => {
                                const embedUrl = btn.getAttribute('data-embed-url') || '';
                                if (!embedUrl.startsWith('https://www.instagram.com/') && !embedUrl.startsWith('https://www.tiktok.com/')) {
                                    return;
                                }
                                titleEl.textContent = btn.getAttribute('data-title') || 'Video Portofolio';
                                platformEl.textContent = btn.getAttribute('data-platform') || 'Portofolio';
                                const socialUrl = btn.getAttribute('data-social-url') || '';
                                if (socialUrl) {
                                    linkEl.href = socialUrl;
                                    linkEl.textContent = (btn.getAttribute('data-cta') || 'Buka Asli') + ' ↗';
                                    linkEl.classList.remove('hidden');
                                } else {
                                    linkEl.classList.add('hidden');
                                }
                                frame.src = embedUrl;
                                if (typeof modal.showModal === 'function') {
                                    modal.showModal();
                                } else {
                                    modal.setAttribute('open', 'open');
                                }
                            });
                        });

                        closeBtn?.addEventListener('click', () => modal.close());
                        modal.addEventListener('click', (e) => {
                            if (e.target === modal) modal.close();
                        });
                        modal.addEventListener('close', stopVideo);
                    })();
                </script>
            </section>
        @endif

        {{-- FAQ Center --}}
        <section id="faq" aria-labelledby="faq-heading" class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Pusat Bantuan</p>
                <h2 id="faq-heading" class="mt-1 font-heading text-2xl font-semibold text-[#26332C] sm:text-3xl">Pertanyaan yang Sering Diajukan</h2>
                <p class="mt-3 text-sm leading-relaxed text-[#5A6860]">Jawaban ringkas mengenai proses survei, estimasi SPK SAW, revisi desain, dan pembayaran di Siram Tumbuh.</p>
            </div>
            <div class="space-y-3 lg:col-span-8">
                @php
                    $faqs = [
                        ['q' => 'Apakah estimasi RAB dari SPK SAW bersifat harga final?', 'a' => 'Estimasi RAB dari SPK SAW merupakan perencanaan awal berdasarkan katalog referensi Mitra Rizki dan Perwali Pontianak. Harga final ditetapkan setelah tim melakukan survei lapangan, pengukuran aktual, dan penyusunan RAB resmi.'],
                        ['q' => 'Bagaimana penanganan tanah gambut di wilayah Pontianak & Kubu Raya?', 'a' => 'Seluruh 7 tema tropis dirancang khusus untuk iklim khatulistiwa Pontianak menggunakan bedengan terangkat (raised bed), geotekstil separator, drainase terkendali, dan formula media tanam seimbang agar akar tidak tergenang dan gambut tetap terjaga.'],
                        ['q' => 'Apakah saya bisa meminta revisi desain 2D sebelum pengerjaan dimulai?', 'a' => 'Ya. Setelah admin mengunggah desain 2D di halaman Detail Proyek, Anda dapat menyetujui desain atau mengajukan permintaan revisi beserta catatan perubahan. Seluruh riwayat versi desain tersimpan rapi.'],
                        ['q' => 'Metode pembayaran apa saja yang didukung?', 'a' => 'Anda dapat membayar secara online melalui Midtrans Snap (Virtual Account, QRIS, e-wallet) maupun transfer bank manual dengan unggah bukti transfer, lengkap dengan Invoice PDF resmi.'],
                    ];
                @endphp
                @foreach ($faqs as $faq)
                    <details class="group rounded-2xl border border-[#E2E5DC] bg-white px-5 py-4">
                        <summary class="flex list-none items-center justify-between gap-4 text-sm font-semibold text-[#26332C]">
                            <span>{{ $faq['q'] }}</span>
                            <span class="text-[#244B3A] transition-transform duration-200 group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 border-t border-[#E2E5DC] pt-3 text-sm leading-relaxed text-[#5A6860]">{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- Climax CTA --}}
        <section class="rounded-3xl bg-[#244B3A] px-6 py-14 text-center text-white sm:px-12">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#D9C5A1]">Mulai Perencanaan Anda</p>
            <h2 class="mx-auto mt-2 max-w-2xl font-heading text-2xl font-semibold sm:text-4xl">Siap Mewujudkan Taman Tropis di Halaman Anda?</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-[#C5D4CB] sm:text-base">
                Gunakan wizard SPK SAW 4 langkah untuk mendapatkan peringkat tema, daftar tanaman adaptif, dan dokumen PDF estimasi RAB secara instan.
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <x-button :href="route('spk.index')" variant="cta" size="lg">Coba Simulasi SPK SAW</x-button>
                <x-button :href="route('booking.create')" variant="outline" size="lg" class="!border-white/35 !bg-white/10 !text-white hover:!bg-white/20">Jadwalkan Survei</x-button>
            </div>
        </section>
    </div>
</x-layout>
