<x-layout title="Perbandingan Tema Taman Tropis — Siram Tumbuh">
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <div>
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Katalog & 7 Tema', 'url' => route('services.index')],
                ['label' => 'Bandingkan Tema'],
            ]" />
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Perbandingan Side-by-Side (Maksimal 3 Tema)</p>
                    <h1 class="mt-1 font-heading text-3xl font-semibold text-[#26332C]">Bandingkan Tema Taman Tropis Pontianak</h1>
                    <p class="mt-2 text-sm text-[#5A6860]">Pilih hingga 3 tema dari 7 tema tropis aktif untuk membandingkan karakter lahan, cahaya, perawatan, estimasi RAB, dan tanaman.</p>
                </div>
                <x-button :href="route('spk.index')" variant="cta" size="sm">Hitung Lewat SPK SAW</x-button>
            </div>
        </div>

        @if ($apiOffline)
            <x-alert variant="warning">Backend API CI4 belum aktif di <code>{{ config('siram.api_url') }}</code>.</x-alert>
        @endif

        @if ($notice)
            <x-alert variant="warning">{{ $notice }}</x-alert>
        @endif

        <x-card>
            <form method="GET" action="{{ route('themes.compare') }}" class="space-y-4">
                <p class="text-sm font-semibold text-[#26332C]">Pilih Tema yang Ingin Dibandingkan (Maksimal 3):</p>
                <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($themes as $t)
                        @php $checked = in_array(strtoupper((string) $t['theme_code']), $selectedCodes, true); @endphp
                        <label class="flex items-start gap-2.5 rounded-xl border {{ $checked ? 'border-[#244B3A] bg-[#ECF2EE]/70' : 'border-[#E2E5DC] bg-white' }} p-3 text-xs cursor-pointer transition-colors hover:border-[#8FAE91]">
                            <input type="checkbox" name="codes[]" value="{{ $t['theme_code'] }}" @checked($checked) class="compare-checkbox mt-0.5 rounded border-[#8FAE91] text-[#244B3A]">
                            <span>
                                <strong class="block text-[#26332C]">{{ $t['theme_code'] }} — {{ $t['theme_name'] }}</strong>
                                <span class="text-[#5A6860]">{{ ucfirst($t['orientation']) }} &middot; {{ $t['primary_function'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span id="compare-counter" class="text-xs font-medium text-[#5A6860]">Terpilih: {{ count($selectedCodes) }}/3 tema</span>
                    <x-button type="submit" variant="primary" size="sm">Tampilkan Perbandingan</x-button>
                </div>
            </form>
        </x-card>

        @if (!empty($selectedThemes))
            <x-card padding="p-0 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E2E5DC] text-left text-sm">
                        <thead class="bg-[#244B3A] text-white">
                            <tr>
                                <th class="w-44 px-5 py-4 text-xs font-semibold uppercase tracking-wider text-[#D9C5A1]">Aspek</th>
                                @foreach ($selectedThemes as $t)
                                    <th class="min-w-[240px] px-5 py-4">
                                        <img src="{{ $api->themePhoto($t['theme_code']) }}" alt="{{ $t['theme_name'] }}" class="mb-3 h-28 w-full rounded-xl object-cover" loading="lazy">
                                        <span class="inline-block rounded-full bg-[#D9C5A1] px-2.5 py-0.5 text-[11px] font-bold text-[#26332C]">{{ $t['theme_code'] }}</span>
                                        <div class="mt-1.5 font-heading text-base font-semibold">{{ $t['theme_name'] }}</div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E5DC] bg-white align-top text-xs">
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-3.5 font-semibold text-[#26332C]">Deskripsi &amp; Karakter</th>
                                @foreach ($selectedThemes as $t)
                                    <td class="px-5 py-3.5 text-[#5A6860]">{{ $t['design_character'] ?? $t['description'] }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-3.5 font-semibold text-[#26332C]">Kesesuaian Lahan Pontianak</th>
                                @foreach ($selectedThemes as $t)
                                    <td class="px-5 py-3.5 text-[#5A6860]">{{ $t['suitability_reason'] ?? '-' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-3.5 font-semibold text-[#26332C]">Orientasi &amp; Kapasitas Luas</th>
                                @foreach ($selectedThemes as $t)
                                    @php
                                        $areaLabel = !empty($t['max_area'])
                                            ? number_format((float) $t['min_area'], 0) . '–' . number_format((float) $t['max_area'], 0) . ' m²'
                                            : '> ' . number_format((float) ($t['min_area'] ?? 0), 0) . ' m²';
                                    @endphp
                                    <td class="px-5 py-3.5 font-semibold text-[#26332C]">
                                        Bidang {{ ucfirst($t['orientation']) }}<br>
                                        <span class="font-normal text-[#5A6860]">Ideal: {{ $areaLabel }} (C4 Ref: {{ $t['profile']['c4_reference'] ?? '-' }}/5)</span>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-3.5 font-semibold text-[#26332C]">Intensitas Cahaya (C1)</th>
                                @foreach ($selectedThemes as $t)
                                    <td class="px-5 py-3.5 text-[#5A6860]">
                                        <strong class="text-[#26332C]">Skor {{ $t['profile']['c1_score'] ?? '-' }}/5</strong><br>
                                        {{ $t['lighting_requirement'] ?? '-' }}
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-3.5 font-semibold text-[#26332C]">Intensitas Perawatan (C2)</th>
                                @foreach ($selectedThemes as $t)
                                    <td class="px-5 py-3.5 text-[#5A6860]">
                                        <strong class="text-[#26332C]">Skor {{ $t['profile']['c2_score'] ?? '-' }}/5</strong><br>
                                        {{ $t['maintenance_effort'] ?? '-' }}
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-3.5 font-semibold text-[#26332C]">Fungsi Utama (C5)</th>
                                @foreach ($selectedThemes as $t)
                                    <td class="px-5 py-3.5 font-bold text-[#244B3A]">{{ $t['primary_function'] }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-3.5 font-semibold text-[#26332C]">Estimasi RAB / m²</th>
                                @foreach ($selectedThemes as $t)
                                    @php $c = $t['cost'] ?? []; @endphp
                                    <td class="px-5 py-3.5">
                                        @if (!empty($c))
                                            <div class="text-sm font-bold text-[#244B3A]">
                                                Rp {{ number_format((float) $c['total_cost_min'], 0, ',', '.') }} – Rp {{ number_format((float) $c['total_cost_max'], 0, ',', '.') }}
                                            </div>
                                            <div class="mt-1 text-[11px] text-[#5A6860]">
                                                Tanah: {{ number_format((float) $c['soil_cost_min'] / 1000, 0) }}–{{ number_format((float) $c['soil_cost_max'] / 1000, 0) }}rb &middot;
                                                Bibit: {{ number_format((float) $c['plant_cost_min'] / 1000, 0) }}–{{ number_format((float) $c['plant_cost_max'] / 1000, 0) }}rb &middot;
                                                Hardscape: {{ number_format((float) $c['hardscape_cost_min'] / 1000, 0) }}–{{ number_format((float) $c['hardscape_cost_max'] / 1000, 0) }}rb &middot;
                                                Jasa: {{ number_format((float) $c['labor_cost_min'] / 1000, 0) }}–{{ number_format((float) $c['labor_cost_max'] / 1000, 0) }}rb
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-3.5 font-semibold text-[#26332C]">Kelebihan &amp; Keterbatasan</th>
                                @foreach ($selectedThemes as $t)
                                    <td class="px-5 py-3.5 space-y-1">
                                        <p class="text-[#1E6B4B]"><strong>+</strong> {{ $t['key_advantage'] ?? '-' }}</p>
                                        <p class="text-[#9A5813]"><strong>&minus;</strong> {{ $t['key_limitation'] ?? '-' }}</p>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-3.5 font-semibold text-[#26332C]">Daftar Tanaman Utama</th>
                                @foreach ($selectedThemes as $t)
                                    <td class="px-5 py-3.5">
                                        <ul class="list-disc list-inside space-y-1 text-[#5A6860]">
                                            @foreach ($t['plants'] ?? [] as $p)
                                                <li><strong class="text-[#26332C]">{{ $p['local_name'] }}</strong> <em>({{ $p['scientific_name'] }})</em></li>
                                            @endforeach
                                        </ul>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-[#F7F8F4] px-5 py-4 font-semibold text-[#26332C]">Aksi</th>
                                @foreach ($selectedThemes as $t)
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <x-button :href="route('themes.show', $t['theme_code'])" variant="outline" size="sm">Detail</x-button>
                                            <x-button :href="route('booking.create', ['theme_code' => $t['theme_code']])" variant="cta" size="sm">Pesan Tema</x-button>
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </x-card>
        @endif
    </div>

    <script>
        (function () {
            const boxes = Array.from(document.querySelectorAll('.compare-checkbox'));
            const counter = document.getElementById('compare-counter');
            boxes.forEach(cb => cb.addEventListener('change', () => {
                if (boxes.filter(b => b.checked).length > 3) cb.checked = false;
                if (counter) counter.textContent = `Terpilih: ${boxes.filter(b => b.checked).length}/3 tema`;
            }));
        })();
    </script>
</x-layout>
