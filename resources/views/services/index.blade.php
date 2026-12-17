<x-layout title="Katalog Layanan &amp; 7 Tema Tropis — Siram Tumbuh">
    <div class="mx-auto max-w-7xl space-y-12 px-4 py-10 sm:px-6 lg:px-8">
        <div>
            <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Katalog & 7 Tema']]" />
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Katalog Layanan &amp; Kurasi Tema</p>
                    <h1 class="mt-1 font-heading text-3xl font-semibold text-[#26332C] sm:text-4xl">Layanan Lanskap &amp; 7 Tema Taman Tropis</h1>
                    <p class="mt-2 max-w-2xl text-sm text-[#5A6860]">Cari paket layanan, bandingkan hingga 3 tema tropis Pontianak, atau lihat referensi harga katalog tanaman dan material.</p>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <x-button :href="route('themes.compare')" variant="outline" size="sm">Bandingkan Tema (Maks 3)</x-button>
                    <x-button :href="route('spk.index')" variant="cta" size="sm">Simulasi SPK SAW</x-button>
                </div>
            </div>
        </div>

        @if ($apiOffline)
            <x-alert variant="warning">Backend API CI4 belum aktif di <code>{{ config('siram.api_url') }}</code>.</x-alert>
        @endif

        {{-- Recently Viewed Strip (localStorage, lightweight) --}}
        <section id="recently-viewed-section" class="hidden" aria-labelledby="recent-heading">
            <div class="flex items-center justify-between">
                <h2 id="recent-heading" class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Terakhir Anda Lihat</h2>
                <button type="button" id="clear-recent-btn" class="text-xs font-medium text-[#5A6860] hover:text-[#244B3A] hover:underline">Bersihkan</button>
            </div>
            <div id="recently-viewed-list" class="mt-3 flex flex-wrap gap-2.5"></div>
        </section>

        {{-- 7 Tema Taman Tropis --}}
        <section aria-labelledby="all-themes">
            <div class="flex items-end justify-between gap-4">
                <h2 id="all-themes" class="font-heading text-2xl font-semibold text-[#26332C]">7 Tema Taman Tropis Pontianak (T01–T07)</h2>
                <span class="text-xs font-medium text-[#5A6860]">{{ count($themes) }} konsep aktif</span>
            </div>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($themes as $theme)
                    @php
                        $costMin = $theme['cost']['total_cost_min'] ?? null;
                        $costMax = $theme['cost']['total_cost_max'] ?? null;
                        $isFav   = in_array(strtoupper((string) ($theme['theme_code'] ?? '')), $savedThemeCodes ?? [], true);
                    @endphp
                    <x-card padding="p-0 overflow-hidden flex flex-col" :hover="true">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#E7EAE2]">
                            <img src="{{ $api->themePhoto($theme['theme_code'] ?? 'T01') }}" alt="{{ $theme['theme_name'] }}" class="h-full w-full object-cover" loading="lazy">
                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="rounded-full bg-[#244B3A]/90 px-2.5 py-0.5 text-xs font-semibold text-white">{{ $theme['theme_code'] }} &middot; {{ $theme['primary_function'] }}</span>
                                <span class="rounded-full bg-white/92 px-2.5 py-0.5 text-xs font-medium text-[#26332C]">{{ ucfirst($theme['orientation'] ?? 'horizontal') }}</span>
                            </div>
                            @if (session()->has('customer_user'))
                                <div class="absolute top-3 right-3">
                                    @if ($isFav)
                                        <form method="POST" action="{{ route('wishlists.destroy', $theme['theme_code']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/92 text-[#B91C1C] shadow-xs" aria-label="Hapus {{ $theme['theme_name'] }} dari favorit">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21s-7-4.5-9.5-8.5C.5 9 2.5 5 6.5 5c2 0 3.7 1 5.5 3 1.8-2 3.5-3 5.5-3 4 0 6 4 4 7.5C19 16.5 12 21 12 21z"/></svg>
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('wishlists.store') }}">
                                            @csrf
                                            <input type="hidden" name="theme_code" value="{{ $theme['theme_code'] }}">
                                            <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/92 text-[#26332C] shadow-xs hover:text-[#244B3A]" aria-label="Simpan {{ $theme['theme_name'] }} ke favorit">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.5-9.5-8.5C.5 9 2.5 5 6.5 5c2 0 3.7 1 5.5 3 1.8-2 3.5-3 5.5-3 4 0 6 4 4 7.5C19 16.5 12 21 12 21z"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="font-heading text-lg font-semibold text-[#26332C]">{{ $theme['theme_name'] }}</h3>
                            <p class="mt-2 flex-1 text-sm text-[#5A6860]">{{ $theme['design_character'] ?? $theme['description'] }}</p>
                            <div class="mt-3 space-y-1 text-xs text-[#5A6860]">
                                <p><strong class="text-[#26332C]">Cahaya:</strong> {{ $theme['lighting_requirement'] ?? '-' }}</p>
                                <p><strong class="text-[#26332C]">Perawatan:</strong> {{ $theme['maintenance_effort'] ?? '-' }}</p>
                            </div>
                            @if ($costMin && $costMax)
                                <div class="mt-4 rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] px-3.5 py-2 text-sm font-bold text-[#244B3A]">
                                    Rp {{ number_format((float) $costMin, 0, ',', '.') }} – Rp {{ number_format((float) $costMax, 0, ',', '.') }} <span class="text-xs font-normal text-[#5A6860]">/ m²</span>
                                </div>
                            @endif
                            <div class="mt-4 grid grid-cols-2 gap-2.5">
                                <x-button :href="route('themes.show', $theme['theme_code'])" variant="outline" size="sm">Lihat 6 Tanaman</x-button>
                                <x-button :href="route('booking.create', ['theme_code' => $theme['theme_code']])" variant="primary" size="sm">Pesan</x-button>
                            </div>
                        </div>
                    </x-card>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3">
                        <x-empty-state title="Tema Tropis Belum Tersedia" description="Periksa koneksi backend CI4 untuk memuat daftar tema taman tropis." />
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Paket Layanan B2C dengan Smart Search, Category Pills, Sorting & Quick View --}}
        <section aria-labelledby="all-packages" class="space-y-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 id="all-packages" class="font-heading text-2xl font-semibold text-[#26332C]">Paket Layanan Siap Pesan</h2>
                    <p class="mt-1 text-xs text-[#5A6860]">Menampilkan {{ count($packages) }} paket layanan.</p>
                </div>

                <form method="GET" action="{{ route('services.index') }}" class="flex w-full flex-wrap items-center gap-2.5 sm:w-auto">
                    @if ($category)
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif
                    <label for="search-pkg" class="sr-only">Cari paket layanan</label>
                    <input id="search-pkg" type="search" name="search" value="{{ $search }}" placeholder="Cari paket taman, kolam..." class="w-full rounded-xl border border-[#D8DDD2] bg-white px-3.5 py-2 text-sm text-[#26332C] sm:w-56">
                    <label for="sort-pkg" class="sr-only">Urutkan paket</label>
                    <select id="sort-pkg" name="sort" onchange="this.form.submit()" class="rounded-xl border border-[#D8DDD2] bg-white px-3.5 py-2 text-sm text-[#26332C]">
                        <option value="default" @selected(($sort ?? 'default') === 'default')>Urutan Standar</option>
                        <option value="price_asc" @selected(($sort ?? '') === 'price_asc')>Harga: Termurah</option>
                        <option value="price_desc" @selected(($sort ?? '') === 'price_desc')>Harga: Termahal</option>
                        <option value="name_asc" @selected(($sort ?? '') === 'name_asc')>Nama: A–Z</option>
                    </select>
                    <x-button type="submit" variant="primary" size="sm">Cari</x-button>
                    @if ($search || $category || ($sort ?? 'default') !== 'default')
                        <a href="{{ route('services.index') }}" class="text-xs font-semibold text-[#5A6860] hover:text-[#244B3A] hover:underline">Reset</a>
                    @endif
                </form>
            </div>

            {{-- Category Filter Pills --}}
            @if (!empty($categories))
                <div class="flex flex-wrap gap-2" role="navigation" aria-label="Filter kategori paket">
                    <a href="{{ route('services.index', array_filter(['search' => $search, 'sort' => ($sort ?? 'default') !== 'default' ? $sort : null])) }}" class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $category === '' ? 'border-[#244B3A] bg-[#244B3A] text-white' : 'border-[#E2E5DC] bg-white text-[#5A6860] hover:border-[#8FAE91] hover:text-[#244B3A]' }}">
                        Semua Kategori
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('services.index', array_filter(['category' => $cat, 'search' => $search, 'sort' => ($sort ?? 'default') !== 'default' ? $sort : null])) }}" class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $category === $cat ? 'border-[#244B3A] bg-[#244B3A] text-white' : 'border-[#E2E5DC] bg-white text-[#5A6860] hover:border-[#8FAE91] hover:text-[#244B3A]' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($packages as $pkg)
                    @php
                        $imgUrl = !empty($pkg['image_url']) ? $api->mediaUrl($pkg['image_url']) : '';
                        $incList = is_array($pkg['included_items'] ?? null) ? array_map(fn($i) => is_array($i) ? ($i['nama'] ?? '') : (string) $i, $pkg['included_items']) : [];
                        $quickPayload = [
                            'id'          => $pkg['id'] ?? '',
                            'name'        => $pkg['name'] ?? '',
                            'category'    => $pkg['category'] ?? '',
                            'price'       => (float) ($pkg['price'] ?? 0),
                            'description' => $pkg['description'] ?? '',
                            'image'       => $imgUrl,
                            'included'    => array_values(array_filter($incList)),
                            'bookingUrl'  => route('booking.create', ['package_id' => $pkg['id'] ?? '']),
                        ];
                    @endphp
                    <x-card padding="p-0 overflow-hidden flex flex-col" :hover="true">
                        @if ($imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $pkg['name'] ?? 'Paket' }}" class="aspect-[16/10] w-full object-cover" loading="lazy">
                        @endif
                        <div class="flex flex-1 flex-col p-6">
                            @if (!empty($pkg['category']))
                                <x-badge variant="sand" class="w-fit">{{ $pkg['category'] }}</x-badge>
                            @endif
                            <h3 class="mt-3 font-heading text-lg font-semibold text-[#26332C]">{{ $pkg['name'] ?? '' }}</h3>
                            <p class="mt-1.5 flex-1 text-sm text-[#5A6860]">{{ $pkg['description'] ?? '' }}</p>
                            <div class="mt-5 flex items-center justify-between gap-2 border-t border-[#E2E5DC] pt-4">
                                <div>
                                    <span class="block text-[11px] text-[#5A6860]">Estimasi Paket</span>
                                    <span class="text-base font-bold text-[#244B3A]">Rp {{ number_format((float) ($pkg['price'] ?? 0), 0, ',', '.') }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" data-quick-view='@json($quickPayload)' class="rounded-xl border border-[#E2E5DC] px-3 py-2 text-xs font-semibold text-[#26332C] hover:bg-[#F7F8F4]">Pratinjau</button>
                                    <x-button :href="route('booking.create', ['package_id' => $pkg['id'] ?? ''])" variant="primary" size="sm">Pilih</x-button>
                                </div>
                            </div>
                        </div>
                    </x-card>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3">
                        <x-empty-state title="Paket Tidak Ditemukan" description="Coba ubah kata kunci pencarian atau pilih kategori lain.">
                            <x-button :href="route('services.index')" variant="outline" size="sm">Reset Filter</x-button>
                        </x-empty-state>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Referensi Harga Katalog Material & Tanaman --}}
        @if (!empty($catalogs))
            <section aria-labelledby="all-catalogs">
                <h2 id="all-catalogs" class="font-heading text-2xl font-semibold text-[#26332C]">Referensi Harga Tanaman &amp; Material</h2>
                <p class="mt-1 text-xs text-[#5A6860]">Daftar harga satuan referensi Mitra Rizki Pontianak untuk transparansi penyusunan RAB.</p>
                <x-card padding="p-0 overflow-hidden mt-5">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#E2E5DC] text-left text-sm">
                            <thead class="bg-[#F7F8F4] text-xs font-semibold uppercase tracking-wide text-[#5A6860]">
                                <tr>
                                    <th class="px-5 py-3.5">Nama Item</th>
                                    <th class="px-5 py-3.5">Kategori</th>
                                    <th class="px-5 py-3.5">Satuan</th>
                                    <th class="px-5 py-3.5 text-right">Harga Referensi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EFF1EB] bg-white">
                                @foreach (array_slice($catalogs, 0, 20) as $item)
                                    <tr class="hover:bg-[#F7F8F4]">
                                        <td class="px-5 py-3 font-medium text-[#26332C]">{{ $item['nama'] ?? '-' }}</td>
                                        <td class="px-5 py-3 text-[#5A6860]">{{ $item['kategori'] ?? '-' }}</td>
                                        <td class="px-5 py-3 text-[#5A6860]">{{ $item['satuan'] ?? '-' }}</td>
                                        <td class="px-5 py-3 text-right font-semibold text-[#244B3A]">Rp {{ number_format((float) ($item['harga'] ?? 0), 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            </section>
        @endif
    </div>

    {{-- Native Dialog Quick View Modal (Zero extra JS libraries) --}}
    <dialog id="package-quick-view" class="m-auto w-[92vw] max-w-lg rounded-2xl border border-[#E2E5DC] bg-white p-0 shadow-2xl">
        <div class="overflow-hidden rounded-2xl">
            <img id="qv-img" src="" alt="" class="hidden h-48 w-full object-cover">
            <div class="p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span id="qv-cat" class="inline-block rounded-full bg-[#F2EDE3] px-2.5 py-0.5 text-xs font-medium text-[#6B4E23]"></span>
                        <h3 id="qv-name" class="mt-2 font-heading text-xl font-semibold text-[#26332C]"></h3>
                    </div>
                    <button type="button" id="qv-close" class="rounded-lg p-1.5 text-[#5A6860] hover:bg-[#F3F4F0]" aria-label="Tutup pratinjau">&times;</button>
                </div>
                <p id="qv-desc" class="mt-3 text-sm leading-relaxed text-[#5A6860]"></p>
                <div id="qv-inc-wrap" class="mt-4 hidden">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#3E6250]">Termasuk dalam Paket:</p>
                    <ul id="qv-inc" class="mt-2 list-disc list-inside space-y-1 text-xs text-[#5A6860]"></ul>
                </div>
                <div class="mt-6 flex items-center justify-between border-t border-[#E2E5DC] pt-4">
                    <div>
                        <span class="block text-[11px] text-[#5A6860]">Estimasi Harga</span>
                        <span id="qv-price" class="text-lg font-bold text-[#244B3A]"></span>
                    </div>
                    <a id="qv-book" href="#" class="rounded-xl bg-[#B45309] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#92400E]">Pesan Paket Ini</a>
                </div>
            </div>
        </div>
    </dialog>

    <script>
        (function () {
            const dlg = document.getElementById('package-quick-view');
            document.querySelectorAll('[data-quick-view]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const p = JSON.parse(btn.getAttribute('data-quick-view') || '{}');
                    const img = document.getElementById('qv-img');
                    if (p.image) { img.src = p.image; img.alt = p.name || ''; img.classList.remove('hidden'); }
                    else { img.classList.add('hidden'); }
                    document.getElementById('qv-cat').textContent = p.category || 'Paket Layanan';
                    document.getElementById('qv-name').textContent = p.name || '';
                    document.getElementById('qv-desc').textContent = p.description || '';
                    document.getElementById('qv-price').textContent = 'Rp ' + Math.round(p.price || 0).toLocaleString('id-ID');
                    document.getElementById('qv-book').href = p.bookingUrl || '#';
                    const incWrap = document.getElementById('qv-inc-wrap');
                    const incList = document.getElementById('qv-inc');
                    if (Array.isArray(p.included) && p.included.length > 0) {
                        incList.textContent = '';
                        p.included.forEach(i => {
                            const li = document.createElement('li');
                            li.textContent = String(i);
                            incList.appendChild(li);
                        });
                        incWrap.classList.remove('hidden');
                    } else {
                        incWrap.classList.add('hidden');
                    }
                    dlg?.showModal();
                });
            });
            document.getElementById('qv-close')?.addEventListener('click', () => dlg?.close());
            dlg?.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });

            // Recently viewed themes (localStorage, safe DOM nodes)
            try {
                const items = JSON.parse(localStorage.getItem('siram_recent_themes') || '[]');
                const sec = document.getElementById('recently-viewed-section');
                const list = document.getElementById('recently-viewed-list');
                if (Array.isArray(items) && items.length > 0 && sec && list) {
                    list.textContent = '';
                    items.forEach(t => {
                        const rawUrl = String(t?.url || '');
                        if (!/^(https?:\/\/|\/)/.test(rawUrl)) return;
                        const a = document.createElement('a');
                        a.href = rawUrl;
                        a.className = 'inline-flex items-center gap-2 rounded-full border border-[#E2E5DC] bg-white px-3.5 py-1.5 text-xs font-medium text-[#26332C] hover:border-[#244B3A]';
                        const strong = document.createElement('strong');
                        strong.className = 'text-[#244B3A]';
                        strong.textContent = String(t?.code || '');
                        a.appendChild(strong);
                        a.appendChild(document.createTextNode(' ' + String(t?.name || '')));
                        list.appendChild(a);
                    });
                    if (list.childElementCount > 0) sec.classList.remove('hidden');
                }
                document.getElementById('clear-recent-btn')?.addEventListener('click', () => {
                    localStorage.removeItem('siram_recent_themes');
                    sec?.classList.add('hidden');
                });
            } catch (_) {}
        })();
    </script>
</x-layout>
