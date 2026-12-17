<x-layout title="Simulasi SPK SAW 7 Tema Tropis — Siram Tumbuh">
    @php
        $bidangVal = old('bidang', $input['bidang'] ?? 'horizontal');
        $c1Val     = (int) old('c1', $input['c1'] ?? 4);
        $c2Val     = (int) old('c2', $input['c2'] ?? 3);
        $c5Val     = old('c5', $input['c5'] ?? 'F1');
    @endphp

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <div>
            <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Rekomendasi SPK SAW']]" />
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Sistem Pendukung Keputusan &middot; SAW 2-Tahap</p>
                    <h1 class="mt-1 font-heading text-3xl font-semibold text-[#26332C] sm:text-4xl">Temukan Tema Taman Tropis Terbaik untuk Lahan Anda</h1>
                    <p class="mt-2 max-w-3xl text-sm text-[#5A6860]">
                        Ikuti 4 langkah singkat untuk menyaring tema berdasarkan bidang &amp; anggaran, lalu memeringkat 7 tema tropis Pontianak dengan bobot tervalidasi (Cahaya 25%, Perawatan 30%, Skala Luas 20%, Fungsi 25%).
                    </p>
                </div>
                <x-button :href="route('themes.compare')" variant="outline" size="sm">Bandingkan Hingga 3 Tema</x-button>
            </div>
        </div>

        @if ($apiError)
            <x-alert variant="error">{{ $apiError }}</x-alert>
        @endif

        {{-- Saved Quotation Quick Access --}}
        @if (!$result && !empty($savedQuotation['recommendations'][0]))
            @php $sqTop = $savedQuotation['recommendations'][0]; @endphp
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#E4D7BE] bg-[#F2EDE3] px-5 py-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#6B4E23]">Estimasi Terakhir Tersimpan (Saved Quotation)</p>
                    <p class="mt-0.5 text-sm font-semibold text-[#26332C]">
                        Rank #1: {{ $sqTop['theme_code'] ?? '' }} — {{ $sqTop['theme_name'] ?? '' }} ({{ $savedQuotation['luas_lahan'] ?? '-' }} m² &middot;
                        Rp {{ number_format((float) ($sqTop['estimated_rab_min'] ?? 0), 0, ',', '.') }} – Rp {{ number_format((float) ($sqTop['estimated_rab_max'] ?? 0), 0, ',', '.') }})
                    </p>
                </div>
                <form method="POST" action="{{ route('spk.export-pdf') }}">
                    @csrf
                    <x-button type="submit" variant="primary" size="sm">Unduh PDF Estimasi Terakhir</x-button>
                </form>
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- 4-Step Progressive SPK Wizard --}}
            <x-card class="lg:col-span-5 h-fit">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span id="wizard-step-label" class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Langkah 1 dari 4</span>
                        <h2 id="wizard-step-title" class="mt-0.5 font-heading text-xl font-semibold text-[#26332C]">Luas &amp; Orientasi Lahan</h2>
                    </div>
                    <button type="button" id="wizard-show-all" class="text-xs font-medium text-[#5A6860] hover:text-[#244B3A] hover:underline">Tampilkan semua</button>
                </div>

                {{-- Progress Indicator --}}
                <div class="mt-4 grid grid-cols-4 gap-1.5" aria-hidden="true">
                    <div data-step-bar="1" class="h-1.5 rounded-full bg-[#244B3A] transition-colors"></div>
                    <div data-step-bar="2" class="h-1.5 rounded-full bg-[#E2E5DC] transition-colors"></div>
                    <div data-step-bar="3" class="h-1.5 rounded-full bg-[#E2E5DC] transition-colors"></div>
                    <div data-step-bar="4" class="h-1.5 rounded-full bg-[#E2E5DC] transition-colors"></div>
                </div>

                @if ($errors->any())
                    <x-alert variant="error" class="mt-4">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </x-alert>
                @endif

                <form id="spk-wizard-form" method="POST" action="{{ route('spk.calculate') }}" class="mt-6 space-y-6">
                    @csrf

                    {{-- STEP 1: Luas & Orientasi Bidang --}}
                    <div data-wizard-step="1" class="space-y-4">
                        <div>
                            <label for="luas_m2" class="field-label">Luas Lahan Pengerjaan (m²)</label>
                            <input id="luas_m2" type="number" step="0.5" min="1" max="5000" name="luas_m2" value="{{ old('luas_m2', $input['luas_m2'] ?? 20) }}" required class="field-input">
                            <p class="mt-1 text-xs text-[#5A6860]">Digunakan untuk skala kapasitas luas C4 (20%) &amp; kalkulasi total RAB.</p>
                            @error('luas_m2') <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p> @enderror
                        </div>

                        <fieldset>
                            <legend class="field-label mb-2">Orientasi Bidang (Filter Tahap 1)</legend>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="group relative flex cursor-pointer flex-col items-center rounded-2xl border p-4 text-center transition-colors {{ $bidangVal === 'horizontal' ? 'border-[#244B3A] bg-[#ECF2EE]/70' : 'border-[#E2E5DC] bg-white hover:border-[#8FAE91]' }}">
                                    <input type="radio" name="bidang" value="horizontal" @checked($bidangVal === 'horizontal') class="sr-only bidang-radio">
                                    <svg class="h-10 w-10 text-[#244B3A]" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <rect x="4" y="22" width="32" height="10" rx="2" />
                                        <path stroke-linecap="round" d="M12 22v-6m8 6v-9m8 9v-5" />
                                    </svg>
                                    <span class="mt-2 text-sm font-semibold text-[#26332C]">Horizontal</span>
                                    <span class="mt-0.5 text-[11px] text-[#5A6860]">Halaman / Tanah</span>
                                </label>
                                <label class="group relative flex cursor-pointer flex-col items-center rounded-2xl border p-4 text-center transition-colors {{ $bidangVal === 'vertikal' ? 'border-[#244B3A] bg-[#ECF2EE]/70' : 'border-[#E2E5DC] bg-white hover:border-[#8FAE91]' }}">
                                    <input type="radio" name="bidang" value="vertikal" @checked($bidangVal === 'vertikal') class="sr-only bidang-radio">
                                    <svg class="h-10 w-10 text-[#244B3A]" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <rect x="11" y="5" width="18" height="30" rx="2" />
                                        <path stroke-linecap="round" d="M16 12h8M16 20h8M16 28h8" />
                                    </svg>
                                    <span class="mt-2 text-sm font-semibold text-[#26332C]">Vertikal</span>
                                    <span class="mt-0.5 text-[11px] text-[#5A6860]">Dinding / Pagar</span>
                                </label>
                            </div>
                        </fieldset>
                    </div>

                    {{-- STEP 2: Anggaran Maksimal --}}
                    <div data-wizard-step="2" class="hidden space-y-4">
                        <div>
                            <label for="anggaran_maksimal" class="field-label">Anggaran Maksimal (Rp) — Filter Kelayakan C3</label>
                            <input id="anggaran_maksimal" type="number" step="100000" min="500000" name="anggaran_maksimal" value="{{ old('anggaran_maksimal', $input['anggaran_maksimal'] ?? 15000000) }}" required class="field-input">
                            <p class="mt-1.5 text-xs text-[#5A6860]">Tema dengan estimasi RAB maksimal di atas anggaran Anda akan disaring otomatis pada Tahap 1.</p>
                            @error('anggaran_maksimal') <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <p class="text-xs font-medium text-[#5A6860]">Pilih Cepat Anggaran:</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ([5000000 => 'Rp 5 jt', 10000000 => 'Rp 10 jt', 15000000 => 'Rp 15 jt', 25000000 => 'Rp 25 jt', 50000000 => 'Rp 50 jt'] as $amt => $lbl)
                                    <button type="button" data-budget-preset="{{ $amt }}" class="rounded-full border border-[#E2E5DC] bg-[#F7F8F4] px-3 py-1 text-xs font-semibold text-[#26332C] hover:border-[#244B3A] hover:bg-[#ECF2EE]">
                                        {{ $lbl }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- STEP 3: Pencahayaan (C1) & Perawatan (C2) --}}
                    <div data-wizard-step="3" class="hidden space-y-4">
                        <div>
                            <label for="c1" class="field-label">C1 — Intensitas Cahaya Matahari (Bobot 25%)</label>
                            <select id="c1" name="c1" required class="field-input">
                                <option value="1" @selected($c1Val === 1)>1 — Sangat Teduh / Indoor</option>
                                <option value="2" @selected($c1Val === 2)>2 — Teduh / Cahaya Tidak Langsung</option>
                                <option value="3" @selected($c1Val === 3)>3 — Semi-Terbuka (3–4 jam matahari)</option>
                                <option value="4" @selected($c1Val === 4)>4 — Cukup Terang (4–6 jam matahari)</option>
                                <option value="5" @selected($c1Val === 5)>5 — Matahari Penuh (5–8 jam/hari)</option>
                            </select>
                            <p class="mt-1 text-xs text-[#5A6860]">Amati lama paparan matahari langsung di lokasi lahan pada siang hari.</p>
                        </div>

                        <div>
                            <label for="c2" class="field-label">C2 — Kesiapan Intensitas Perawatan (Bobot 30%)</label>
                            <select id="c2" name="c2" required class="field-input">
                                <option value="1" @selected($c2Val === 1)>1 — Sangat Ringan</option>
                                <option value="2" @selected($c2Val === 2)>2 — Ringan (1–2 jam/minggu)</option>
                                <option value="3" @selected($c2Val === 3)>3 — Sedang (2–3 jam/minggu)</option>
                                <option value="4" @selected($c2Val === 4)>4 — Cukup Rutin (3–4 jam/minggu)</option>
                                <option value="5" @selected($c2Val === 5)>5 — Intensif (4–6 jam/minggu, termasuk kolam)</option>
                            </select>
                            <p class="mt-1 text-xs text-[#5A6860]">Pilih waktu perawatan rutin yang realistis Anda sediakan setiap minggu.</p>
                        </div>
                    </div>

                    {{-- STEP 4: Fungsi Utama (C5) & Submit --}}
                    <div data-wizard-step="4" class="hidden space-y-4">
                        <div>
                            <label for="c5" class="field-label">C5 — Fungsi Utama Taman (Bobot 25%)</label>
                            <select id="c5" name="c5" required class="field-input">
                                <option value="F1" @selected($c5Val === 'F1')>F1 — Estetika, Bunga &amp; Dekorasi Taman</option>
                                <option value="F2" @selected($c5Val === 'F2')>F2 — Keteduhan &amp; Kesejukan</option>
                                <option value="F3" @selected($c5Val === 'F3')>F3 — Taman Produktif / Pangan &amp; Bumbu Dapur</option>
                                <option value="F4" @selected($c5Val === 'F4')>F4 — Relaksasi &amp; Elemen Air (Kolam)</option>
                                <option value="F5" @selected($c5Val === 'F5')>F5 — Dekorasi Dinding (Vertical Garden)</option>
                            </select>
                            <p class="mt-1 text-xs text-[#5A6860]">Menentukan prioritas karakter ruang hijau yang paling Anda inginkan.</p>
                        </div>

                        <div class="rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] p-3.5 text-xs text-[#5A6860]">
                            <strong class="text-[#26332C]">Siap Menghitung:</strong> Backend CI4 akan menyaring tema layak (Tahap 1) dan menghitung peringkat SAW lengkap dengan rincian RAB &amp; 6 tanaman per tema (Tahap 2).
                        </div>
                    </div>

                    {{-- Wizard Navigation Buttons --}}
                    <div id="wizard-nav" class="flex items-center justify-between gap-3 border-t border-[#E2E5DC] pt-4">
                        <button type="button" id="wizard-prev" class="hidden rounded-xl border border-[#E2E5DC] bg-white px-4 py-2.5 text-sm font-semibold text-[#26332C] hover:bg-[#F7F8F4]">
                            &larr; Sebelumnya
                        </button>
                        <button type="button" id="wizard-next" class="ml-auto rounded-xl bg-[#244B3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1A382B]">
                            Lanjut &rarr;
                        </button>
                        <button type="submit" id="wizard-submit" class="hidden ml-auto inline-flex items-center gap-2 rounded-xl bg-[#B45309] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#92400E] disabled:opacity-60">
                            <span id="wizard-submit-label">Hitung Rekomendasi &amp; RAB</span>
                        </button>
                    </div>
                </form>
            </x-card>

            {{-- Hasil Rekomendasi SPK SAW --}}
            <div class="lg:col-span-7 space-y-6">
                @if ($result)
                    @php
                        $topCodes   = array_map(fn($r) => $r['theme_code'] ?? '', $result['recommendations'] ?? []);
                        $calcDetail = $result['calculation_detail'] ?? null;
                    @endphp
                    <x-card>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Hasil Rekomendasi Aktual</p>
                                <h2 class="mt-0.5 font-heading text-2xl font-semibold text-[#26332C]">Pemeringkatan Tema Tropis Anda</h2>
                                <p class="text-xs text-[#5A6860]">Luas {{ $result['luas_lahan'] }} m² &middot; Skala C4: {{ $result['skala_luas_c4'] ?? '-' }}/5 &middot; Bidang {{ ucfirst($result['bidang'] ?? 'semua') }}</p>
                            </div>
                            @if (!empty($result['has_eligible']))
                                <div class="flex flex-wrap gap-2">
                                    @if (count($topCodes) >= 2)
                                        <x-button :href="route('themes.compare', ['codes' => implode(',', $topCodes)])" variant="outline" size="sm">Bandingkan Top-{{ count($topCodes) }}</x-button>
                                    @endif
                                    <form method="POST" action="{{ route('spk.export-pdf') }}">
                                        @csrf
                                        <x-button type="submit" variant="primary" size="sm">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0-4-4m4 4 4-4M4 18h16" />
                                            </svg>
                                            Unduh RAB (PDF)
                                        </x-button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        @if (empty($result['has_eligible']))
                            <x-alert variant="warning" class="mt-5">
                                {{ $result['notice_message'] ?? 'Tidak ada tema yang lolos filter kelayakan anggaran/bidang.' }}
                            </x-alert>
                        @else
                            {{-- Grafik Batang Perbandingan Skor (Pure CSS/Tailwind, Zero JS Chart Library) --}}
                            @if (!empty($calcDetail['eligible_matrix']))
                                <div class="mt-5 rounded-2xl border border-[#E2E5DC] bg-[#F7F8F4] p-4">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-[#3E6250]">Grafik Perbandingan Skor Kecocokan SAW</p>
                                    <div class="mt-3 space-y-2.5">
                                        @foreach ($calcDetail['eligible_matrix'] as $bar)
                                            @php $pct = max(4, min(100, (float) ($bar['match_percentage'] ?? 0))); @endphp
                                            <div>
                                                <div class="flex justify-between text-xs">
                                                    <span class="font-semibold text-[#26332C]">#{{ $bar['rank'] }} {{ $bar['theme_code'] }} — {{ $bar['theme_name'] }}</span>
                                                    <span class="font-bold text-[#244B3A]">{{ $bar['match_percentage'] }}%</span>
                                                </div>
                                                <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-[#E2E5DC]">
                                                    <div class="h-full rounded-full {{ $bar['rank'] === 1 ? 'bg-[#244B3A]' : 'bg-[#8FAE91]' }}" style="width: {{ $pct }}%"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Ranking Cards Top-3 --}}
                            <div class="mt-6 space-y-5">
                                @foreach ($result['recommendations'] ?? [] as $rec)
                                    <div class="overflow-hidden rounded-2xl border {{ $rec['rank'] === 1 ? 'border-[#244B3A] bg-[#ECF2EE]/35' : 'border-[#E2E5DC] bg-white' }}">
                                        <div class="grid sm:grid-cols-12">
                                            @if (isset($api))
                                                <div class="sm:col-span-4 bg-[#E7EAE2]">
                                                    <img src="{{ $api->themePhoto($rec['theme_code'] ?? 'T01') }}" alt="{{ $rec['theme_name'] }}" class="h-44 w-full object-cover sm:h-full" loading="lazy">
                                                </div>
                                            @endif
                                            <div class="p-5 {{ isset($api) ? 'sm:col-span-8' : 'sm:col-span-12' }}">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <x-badge variant="{{ $rec['rank'] === 1 ? 'cta' : 'forest' }}">Peringkat #{{ $rec['rank'] }}</x-badge>
                                                        <x-badge variant="neutral">{{ $rec['theme_code'] }}</x-badge>
                                                    </div>
                                                    <span class="text-xs font-bold text-[#244B3A]">Kecocokan {{ $rec['match_percentage'] }}%</span>
                                                </div>

                                                <h3 class="mt-2 font-heading text-xl font-semibold text-[#26332C]">{{ $rec['theme_name'] }}</h3>
                                                <p class="mt-1 text-xs leading-relaxed text-[#5A6860]">{{ $rec['design_character'] ?? $rec['description'] }}</p>

                                                <div class="mt-3 rounded-xl border border-[#E2E5DC] bg-white px-3.5 py-2.5">
                                                    <span class="block text-[11px] text-[#5A6860]">Estimasi RAB ({{ $result['luas_lahan'] }} m²)</span>
                                                    <span class="font-heading text-base font-bold text-[#244B3A]">
                                                        Rp {{ number_format((float) $rec['estimated_rab_min'], 0, ',', '.') }} – Rp {{ number_format((float) $rec['estimated_rab_max'], 0, ',', '.') }}
                                                    </span>
                                                </div>

                                                @if (!empty($rec['catatan_teknis']))
                                                    <p class="mt-2.5 rounded-lg bg-[#FDF5E8] px-3 py-2 text-xs text-[#854D0E]">{{ $rec['catatan_teknis'] }}</p>
                                                @endif

                                                @if (!empty($rec['cost_breakdown']))
                                                    <div class="mt-3 grid gap-1.5 sm:grid-cols-2">
                                                        @foreach ($rec['cost_breakdown'] as $cb)
                                                            <div class="flex justify-between rounded-lg bg-[#F7F8F4] px-2.5 py-1.5 text-[11px]">
                                                                <span class="text-[#5A6860]">{{ $cb['komponen'] }}</span>
                                                                <span class="font-semibold text-[#26332C]">Rp {{ number_format((float) $cb['min'] / 1000, 0) }}–{{ number_format((float) $cb['max'] / 1000, 0) }}rb</span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif

                                                @if (!empty($rec['plants']))
                                                    <div class="mt-3 flex flex-wrap gap-1">
                                                        @foreach ($rec['plants'] as $p)
                                                            <span class="rounded-full border border-[#E2E5DC] bg-white px-2.5 py-0.5 text-[11px] text-[#26332C]">{{ $p['local_name'] }}</span>
                                                        @endforeach
                                                    </div>
                                                @endif

                                                <div class="mt-4 flex flex-wrap gap-2">
                                                    <x-button :href="route('booking.create', ['theme_code' => $rec['theme_code'], 'luas' => $result['luas_lahan']])" variant="cta" size="sm">Pesan Tema Ini</x-button>
                                                    <x-button :href="route('themes.show', $rec['theme_code'])" variant="outline" size="sm">Detail &amp; 6 Tanaman</x-button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Filtered Out Tahap 1 --}}
                        @if (!empty($result['filtered_out']))
                            <div class="mt-6 border-t border-[#E2E5DC] pt-5">
                                <h3 class="text-xs font-semibold uppercase tracking-wide text-[#5A6860]">Tema Tersaring pada Filter Tahap 1 ({{ count($result['filtered_out']) }})</h3>
                                <ul class="mt-2.5 space-y-2 text-xs">
                                    @foreach ($result['filtered_out'] as $fo)
                                        <li class="rounded-xl bg-[#F7F8F4] px-3.5 py-2.5 text-[#5A6860]">
                                            <strong class="text-[#26332C]">{{ $fo['theme_code'] }} — {{ $fo['theme_name'] }}</strong>
                                            <span class="ml-1 font-semibold text-[#B91C1C]">({{ $fo['status'] }})</span>: {{ $fo['alasan_filter'] }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </x-card>

                    {{-- Expandable Transparansi Matriks SAW (Agar halaman tetap rapi & tenang) --}}
                    @if (!empty($calcDetail['eligible_matrix']))
                        <details class="group rounded-2xl border border-[#E2E5DC] bg-white p-6">
                            <summary class="flex list-none items-center justify-between gap-4">
                                <div>
                                    <x-badge variant="forest">Transparansi Backend SAW</x-badge>
                                    <h2 class="mt-1.5 font-heading text-lg font-semibold text-[#26332C]">Detail Matriks Perhitungan SPK SAW</h2>
                                    <p class="text-xs text-[#5A6860]">Klik untuk membuka tabel nilai mentah (X), normalisasi (R), perkalian bobot (W &times; R), dan nilai preferensi akhir (V).</p>
                                </div>
                                <span class="rounded-xl border border-[#E2E5DC] px-3 py-1.5 text-xs font-semibold text-[#244B3A] group-open:bg-[#ECF2EE]">Tampilkan / Tutup</span>
                            </summary>

                            <div class="mt-5 space-y-5 border-t border-[#E2E5DC] pt-5">
                                <div class="grid gap-3 sm:grid-cols-2 text-xs">
                                    <div class="rounded-xl bg-[#F7F8F4] p-3.5">
                                        <p class="font-semibold text-[#26332C]">Input Pelanggan:</p>
                                        <p class="mt-1 text-[#5A6860]">
                                            Luas: <strong>{{ $calcDetail['inputs']['luas_m2'] ?? '-' }} m²</strong> (C4={{ $calcDetail['inputs']['c4_dynamic_score'] ?? '-' }}) &middot;
                                            Bidang: <strong>{{ ucfirst($calcDetail['inputs']['bidang'] ?? '-') }}</strong> &middot;
                                            Anggaran: <strong>Rp {{ number_format((float) ($calcDetail['inputs']['anggaran_maksimal'] ?? 0), 0, ',', '.') }}</strong><br>
                                            Preferensi: C1={{ $calcDetail['inputs']['c1'] ?? '-' }}, C2={{ $calcDetail['inputs']['c2'] ?? '-' }}, C5={{ $calcDetail['inputs']['c5'] ?? '-' }}
                                        </p>
                                    </div>
                                    <div class="rounded-xl bg-[#F7F8F4] p-3.5">
                                        <p class="font-semibold text-[#26332C]">Bobot Kriteria SAW:</p>
                                        <p class="mt-1 text-[#5A6860]">
                                            @foreach ($calcDetail['criteria'] ?? [] as $cr)
                                                <span class="mr-2 inline-block"><strong>C{{ $cr['id'] }}:</strong> {{ $cr['weight'] }}% ({{ $cr['weight_ratio'] }})</span>
                                            @endforeach
                                            <span class="inline-block"><strong>C3:</strong> Filter Tahap 1</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="overflow-x-auto">
                                    <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#3E6250]">1. Matriks Nilai Mentah (X) &amp; Normalisasi (R)</h3>
                                    <table class="min-w-full divide-y divide-[#E2E5DC] text-left text-xs">
                                        <thead class="bg-[#F7F8F4] font-semibold text-[#26332C]">
                                            <tr>
                                                <th class="px-3 py-2">Alternatif</th>
                                                @foreach ($calcDetail['criteria'] ?? [] as $cr)
                                                    <th class="px-3 py-2 text-center">C{{ $cr['id'] }} (X / R)</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#EFF1EB]">
                                            @foreach ($calcDetail['eligible_matrix'] as $row)
                                                <tr>
                                                    <td class="px-3 py-2 font-medium text-[#26332C]">{{ $row['theme_code'] }} — {{ $row['theme_name'] }}</td>
                                                    @foreach ($calcDetail['criteria'] ?? [] as $cr)
                                                        @php $cid = $cr['id']; @endphp
                                                        <td class="px-3 py-2 text-center font-mono text-[#5A6860]">
                                                            {{ $row['raw_scores'][$cid] ?? '-' }} / <strong class="text-[#26332C]">{{ number_format((float) ($row['normalized_scores'][$cid] ?? 0), 4) }}</strong>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-[#F7F8F4] font-semibold text-[#5A6860]">
                                                <td class="px-3 py-2">Nilai Maksimum (max X)</td>
                                                @foreach ($calcDetail['criteria'] ?? [] as $cr)
                                                    <td class="px-3 py-2 text-center font-mono">{{ $calcDetail['max_per_criteria'][$cr['id']] ?? '-' }}</td>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div class="overflow-x-auto">
                                    <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#3E6250]">2. Perkalian Bobot (W &times; R), Preferensi (V) &amp; Ranking</h3>
                                    <table class="min-w-full divide-y divide-[#E2E5DC] text-left text-xs">
                                        <thead class="bg-[#F7F8F4] font-semibold text-[#26332C]">
                                            <tr>
                                                <th class="px-3 py-2">Rank</th>
                                                <th class="px-3 py-2">Alternatif</th>
                                                @foreach ($calcDetail['criteria'] ?? [] as $cr)
                                                    <th class="px-3 py-2 text-center">W{{ $cr['id'] }}&times;R{{ $cr['id'] }}</th>
                                                @endforeach
                                                <th class="px-3 py-2 text-right">Preferensi (V)</th>
                                                <th class="px-3 py-2 text-right">Skor %</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#EFF1EB]">
                                            @foreach ($calcDetail['eligible_matrix'] as $row)
                                                <tr class="{{ $row['rank'] <= 3 ? 'bg-[#ECF2EE]/40' : '' }}">
                                                    <td class="px-3 py-2 font-bold text-[#244B3A]">#{{ $row['rank'] }}</td>
                                                    <td class="px-3 py-2 font-medium text-[#26332C]">{{ $row['theme_code'] }} — {{ $row['theme_name'] }}</td>
                                                    @foreach ($calcDetail['criteria'] ?? [] as $cr)
                                                        @php $cid = $cr['id']; @endphp
                                                        <td class="px-3 py-2 text-center font-mono text-[#5A6860]">{{ number_format((float) ($row['weighted_scores'][$cid] ?? 0), 4) }}</td>
                                                    @endforeach
                                                    <td class="px-3 py-2 text-right font-mono font-bold text-[#26332C]">{{ number_format((float) $row['preference_score'], 4) }}</td>
                                                    <td class="px-3 py-2 text-right font-bold text-[#244B3A]">{{ $row['match_percentage'] }}%</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </details>
                    @endif
                @else
                    <x-card class="flex flex-col justify-center py-12">
                        <x-badge variant="sand" class="w-fit">Panduan Wizard 4 Langkah</x-badge>
                        <h2 class="mt-3 font-heading text-2xl font-semibold text-[#26332C]">Rekomendasi Cerdas Berbasis Iklim Pontianak</h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#5A6860]">
                            Lengkapi 4 langkah di sebelah kiri untuk membandingkan 7 tema taman tropis Pontianak (`T01–T07`). Hasil menampilkan Top-3 tema paling cocok, grafik perbandingan skor, estimasi RAB 4 komponen, daftar 6 tanaman, dan opsi ekspor dokumen RAB PDF.
                        </p>
                        <ol class="mt-6 grid gap-3 sm:grid-cols-2 text-xs">
                            <li class="rounded-xl bg-[#F7F8F4] p-3.5"><strong class="text-[#244B3A]">1. Luas &amp; Bidang</strong><p class="mt-1 text-[#5A6860]">Menentukan orientasi horizontal/vertikal &amp; skala luas C4.</p></li>
                            <li class="rounded-xl bg-[#F7F8F4] p-3.5"><strong class="text-[#244B3A]">2. Anggaran Maksimal</strong><p class="mt-1 text-[#5A6860]">Filter kelayakan biaya mutlak pada Tahap 1.</p></li>
                            <li class="rounded-xl bg-[#F7F8F4] p-3.5"><strong class="text-[#244B3A]">3. Cahaya &amp; Perawatan</strong><p class="mt-1 text-[#5A6860]">Bobot 55% gabungan untuk kesehatan jangka panjang tanaman.</p></li>
                            <li class="rounded-xl bg-[#F7F8F4] p-3.5"><strong class="text-[#244B3A]">4. Fungsi Utama</strong><p class="mt-1 text-[#5A6860]">Menyelaraskan estetika, keteduhan, pangan, air, atau dinding.</p></li>
                        </ol>
                    </x-card>
                @endif
            </div>
        </div>
    </div>

    <script>
        (function () {
            const titles = {
                1: 'Luas & Orientasi Lahan',
                2: 'Anggaran Maksimal (Filter Tahap 1)',
                3: 'Pencahayaan & Kesiapan Perawatan',
                4: 'Fungsi Utama & Hitung SAW'
            };
            const steps = Array.from(document.querySelectorAll('[data-wizard-step]'));
            const bars = Array.from(document.querySelectorAll('[data-step-bar]'));
            const prevBtn = document.getElementById('wizard-prev');
            const nextBtn = document.getElementById('wizard-next');
            const submitBtn = document.getElementById('wizard-submit');
            const showAllBtn = document.getElementById('wizard-show-all');
            const stepLabel = document.getElementById('wizard-step-label');
            const stepTitle = document.getElementById('wizard-step-title');
            const form = document.getElementById('spk-wizard-form');

            let current = 1;
            let showAll = {{ $errors->any() || $result ? 'true' : 'false' }};

            function render() {
                if (showAll) {
                    steps.forEach(s => s.classList.remove('hidden'));
                    bars.forEach(b => { b.classList.add('bg-[#244B3A]'); b.classList.remove('bg-[#E2E5DC]'); });
                    prevBtn?.classList.add('hidden');
                    nextBtn?.classList.add('hidden');
                    submitBtn?.classList.remove('hidden');
                    if (stepLabel) stepLabel.textContent = 'Mode Lengkap (4 Kriteria)';
                    if (stepTitle) stepTitle.textContent = 'Sesuaikan Kondisi & Preferensi';
                    if (showAllBtn) showAllBtn.textContent = 'Mode bertahap';
                    return;
                }
                steps.forEach(s => s.classList.toggle('hidden', Number(s.dataset.wizardStep) !== current));
                bars.forEach(b => {
                    const active = Number(b.dataset.stepBar) <= current;
                    b.classList.toggle('bg-[#244B3A]', active);
                    b.classList.toggle('bg-[#E2E5DC]', !active);
                });
                prevBtn?.classList.toggle('hidden', current === 1);
                nextBtn?.classList.toggle('hidden', current === 4);
                submitBtn?.classList.toggle('hidden', current !== 4);
                if (stepLabel) stepLabel.textContent = `Langkah ${current} dari 4`;
                if (stepTitle) stepTitle.textContent = titles[current] || '';
                if (showAllBtn) showAllBtn.textContent = 'Tampilkan semua';
            }

            prevBtn?.addEventListener('click', () => { if (current > 1) { current--; render(); } });
            nextBtn?.addEventListener('click', () => { if (current < 4) { current++; render(); } });
            showAllBtn?.addEventListener('click', () => { showAll = !showAll; render(); });

            document.querySelectorAll('.bidang-radio').forEach(r => {
                r.addEventListener('change', () => {
                    document.querySelectorAll('.bidang-radio').forEach(x => {
                        const lbl = x.closest('label');
                        lbl?.classList.toggle('border-[#244B3A]', x.checked);
                        lbl?.classList.toggle('bg-[#ECF2EE]/70', x.checked);
                        lbl?.classList.toggle('border-[#E2E5DC]', !x.checked);
                    });
                });
            });

            document.querySelectorAll('[data-budget-preset]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById('anggaran_maksimal');
                    if (input) input.value = btn.dataset.budgetPreset;
                });
            });

            form?.addEventListener('submit', () => {
                if (submitBtn) submitBtn.disabled = true;
                const lbl = document.getElementById('wizard-submit-label');
                if (lbl) lbl.textContent = 'Menghitung SPK SAW...';
            });

            render();
        })();
    </script>
</x-layout>
