<x-layout title="Pesan Survei Taman — Siram Tumbuh">
    @php
        $prefillLength  = $selectedArea ? round(sqrt((float) $selectedArea), 1) : 4;
        $prefillWidth   = $selectedArea ? round(((float) $selectedArea) / max(1, $prefillLength), 1) : 4;
        $selectedPkgObj = collect($packages)->firstWhere('id', (int) $selectedPackageId);
    @endphp

    <div class="mx-auto max-w-6xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Booking Survei'],
        ]" />

        <div class="border-b border-[#E2E5DC] pb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#3E6250]">Langkah Awal Pembangunan Taman</p>
            <h1 class="mt-1 font-heading text-3xl font-semibold text-[#26332C]">Booking Survei &amp; Pembuatan Taman</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-[#5A6860]">Lengkapi detail lokasi lahan Anda. Pesanan langsung diteruskan ke tim lapangan Mitra Rizki Pontianak untuk penjadwalan survei dan penyusunan desain 2D serta RAB resmi.</p>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Form Booking --}}
            <x-card class="lg:col-span-8">
                @if ($errors->any())
                    <x-alert variant="error" class="mb-6">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </x-alert>
                @endif

                <form method="POST" action="{{ route('booking.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <h2 class="font-heading text-lg font-semibold text-[#26332C]">1. Data Kontak &amp; Lokasi</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="nama_klien" class="field-label">Nama Pemesan</label>
                                <input id="nama_klien" type="text" name="nama_klien" value="{{ old('nama_klien', $user['name'] ?? '') }}" required class="field-input">
                            </div>
                            <div>
                                <label for="telepon" class="field-label">No. WhatsApp / HP</label>
                                <input id="telepon" type="tel" name="telepon" value="{{ old('telepon', $user['phone'] ?? '') }}" required placeholder="08xxxxxxxxxx" class="field-input">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="alamat" class="field-label">Alamat Lengkap Lokasi Taman</label>
                            <textarea id="alamat" name="alamat" rows="2" required placeholder="Contoh: Jl. Ahmad Yani II, Sungai Raya, Kubu Raya" class="field-input">{{ old('alamat', $user['address'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="border-t border-[#E2E5DC] pt-6">
                        <h2 class="font-heading text-lg font-semibold text-[#26332C]">2. Pilihan Tema &amp; Dimensi Lahan</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="theme_code" class="field-label">Tema Tropis Pilihan (Opsional)</label>
                                <select id="theme_code" name="theme_code" class="field-input">
                                    <option value="">-- Konsultasikan saat survei --</option>
                                    @foreach ($themes as $t)
                                        <option value="{{ $t['theme_code'] }}" @selected(old('theme_code', $selectedThemeCode) === ($t['theme_code'] ?? ''))>
                                            {{ $t['theme_code'] }} — {{ $t['theme_name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="package_name" class="field-label">Paket Layanan (Opsional)</label>
                                <select id="package_name" name="package_name" class="field-input">
                                    <option value="">-- Custom / Sesuai Tema --</option>
                                    @foreach ($packages as $pkg)
                                        <option value="{{ $pkg['name'] }}" @selected(old('package_name', $selectedPkgObj['name'] ?? '') === ($pkg['name'] ?? ''))>
                                            {{ $pkg['name'] }} (Rp {{ number_format((float) ($pkg['price'] ?? 0), 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="panjang" class="field-label">Estimasi Panjang Lahan (m)</label>
                                <input id="panjang" type="number" step="0.1" min="0.5" max="500" name="panjang" value="{{ old('panjang', $prefillLength) }}" required class="field-input">
                            </div>
                            <div>
                                <label for="lebar" class="field-label">Estimasi Lebar Lahan (m)</label>
                                <input id="lebar" type="number" step="0.1" min="0.5" max="500" name="lebar" value="{{ old('lebar', $prefillWidth) }}" required class="field-input">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-[#E2E5DC] pt-6">
                        <h2 class="font-heading text-lg font-semibold text-[#26332C]">3. Foto Lahan &amp; Catatan Tambahan</h2>
                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="foto_lokasi" class="field-label">Foto Kondisi Lahan Saat Ini (Opsional, maks 5 MB)</label>
                                <input id="foto_lokasi" type="file" name="foto_lokasi" accept="image/*" class="field-input text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-[#ECF2EE] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#244B3A] hover:file:bg-[#DCE7DF]">
                            </div>
                            <div>
                                <label for="catatan" class="field-label">Catatan Tambahan</label>
                                <textarea id="catatan" name="catatan" rows="3" placeholder="Tuliskan preferensi jadwal survei, arah matahari, atau kebutuhan khusus seperti drainase/kolam..." class="field-input">{{ old('catatan') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#E2E5DC] pt-5">
                        <x-button variant="outline" :href="route('spk.index')">Kembali ke SPK</x-button>
                        <x-button type="submit" variant="cta">Kirim Pesanan Survei</x-button>
                    </div>
                </form>
            </x-card>

            {{-- Live Area Summary & Alur Survei --}}
            <aside class="lg:col-span-4 space-y-5">
                <x-card class="bg-[#244B3A] text-white border-[#1A382B]">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#D9C5A1]">Ringkasan Estimasi Lahan</p>
                    <p class="mt-3 font-heading text-3xl font-semibold tabular-nums">
                        <span id="booking-area-preview">{{ number_format((float) old('panjang', $prefillLength) * (float) old('lebar', $prefillWidth), 1, ',', '.') }}</span> m²
                    </p>
                    <p class="mt-1.5 text-xs text-white/80">
                        Perkiraan luas dari dimensi panjang &times; lebar yang Anda isi. Pengukuran presisi dilakukan kembali saat survei lokasi.
                    </p>
                </x-card>

                <x-card>
                    <h2 class="font-heading text-base font-semibold text-[#26332C]">Alur Setelah Booking</h2>
                    <ol class="mt-4 space-y-3 text-sm text-[#5A6860]">
                        <li class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#ECF2EE] text-xs font-semibold text-[#244B3A]">1</span>
                            <span>Admin Mitra Rizki mengonfirmasi jadwal survei melalui WhatsApp &amp; notifikasi sistem.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#ECF2EE] text-xs font-semibold text-[#244B3A]">2</span>
                            <span>Tim lapangan mengukur area, pencahayaan, dan kondisi tanah Pontianak/Kubu Raya.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#ECF2EE] text-xs font-semibold text-[#244B3A]">3</span>
                            <span>Desain 2D &amp; RAB detail diunggah ke halaman proyek Anda untuk ditinjau, direvisi, atau disetujui.</span>
                        </li>
                    </ol>
                </x-card>
            </aside>
        </div>
    </div>

    <script>
        (function () {
            const pInput = document.getElementById('panjang');
            const lInput = document.getElementById('lebar');
            const out = document.getElementById('booking-area-preview');
            function updateArea() {
                const p = parseFloat(pInput?.value || '0');
                const l = parseFloat(lInput?.value || '0');
                if (out && p > 0 && l > 0) {
                    out.textContent = (p * l).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
                }
            }
            pInput?.addEventListener('input', updateArea);
            lInput?.addEventListener('input', updateArea);
        })();
    </script>
</x-layout>
