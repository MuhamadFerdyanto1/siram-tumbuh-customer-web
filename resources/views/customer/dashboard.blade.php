<x-layout title="Dashboard Pelanggan — Siram Tumbuh">
    @php
        $avatarUrl = $api->mediaUrl($user['avatar'] ?? null);
        $initials  = strtoupper(mb_substr(trim((string) ($user['name'] ?? 'P')), 0, 2));
        $activePct = $activeProject ? max(0, min(100, (int) round((float) ($activeProject['progress'] ?? 0)))) : 0;
    @endphp

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        {{-- Editorial Forest Header --}}
        <section class="rounded-3xl bg-[#244B3A] p-6 text-white sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Foto Profil" class="h-16 w-16 rounded-2xl border-2 border-[#D9C5A1]/60 object-cover">
                    @else
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/15 font-heading text-xl font-semibold text-white">
                            {{ $initials }}
                        </div>
                    @endif
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#D9C5A1]">Dashboard Pelanggan</p>
                        <h1 class="mt-0.5 font-heading text-2xl font-semibold sm:text-3xl">Halo, {{ $user['name'] ?? 'Pelanggan' }}</h1>
                        <p class="mt-1 text-sm text-[#C5D4CB]">{{ $user['email'] ?? '' }} @if(!empty($user['phone'])) &middot; {{ $user['phone'] }} @endif</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <x-button :href="route('spk.index')" variant="cta" size="sm">Simulasi SPK</x-button>
                    <x-button :href="route('booking.create')" variant="outline" size="sm" class="!border-white/35 !bg-white !text-[#244B3A]">+ Booking Survei</x-button>
                    <x-button :href="route('profile.show')" variant="outline" size="sm" class="!border-white/35 !bg-white/10 !text-white hover:!bg-white/20">Profil</x-button>
                </div>
            </div>
        </section>

        @if ($apiError)
            <x-alert variant="error">{{ $apiError }}</x-alert>
        @endif

        {{-- Saved Quotation Quick Access --}}
        @if (!empty($savedQuotation['recommendations'][0]))
            @php $sq = $savedQuotation['recommendations'][0]; @endphp
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#E4D7BE] bg-[#F2EDE3] px-5 py-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#6B4E23]">Estimasi SPK Tersimpan</p>
                    <p class="mt-0.5 text-sm font-semibold text-[#26332C]">
                        {{ $sq['theme_code'] ?? '' }} — {{ $sq['theme_name'] ?? '' }} ({{ $savedQuotation['luas_lahan'] ?? '-' }} m²)
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('spk.export-pdf') }}">
                        @csrf
                        <x-button type="submit" variant="primary" size="sm">Unduh RAB PDF</x-button>
                    </form>
                    <x-button :href="route('booking.create', ['theme_code' => $sq['theme_code'] ?? '', 'luas' => $savedQuotation['luas_lahan'] ?? ''])" variant="cta" size="sm">Lanjut Booking</x-button>
                </div>
            </div>
        @endif

        {{-- 4 KPI Cards --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-card padding="p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#5A6860]">Total Proyek</p>
                <p class="mt-2 font-heading text-3xl font-semibold text-[#26332C]">{{ $stats['total'] }}</p>
                <a href="{{ route('projects.index') }}" class="mt-3 inline-block text-xs font-semibold text-[#244B3A] hover:underline">Lihat semua proyek &rarr;</a>
            </x-card>
            <x-card padding="p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#5A6860]">Proyek Aktif</p>
                <p class="mt-2 font-heading text-3xl font-semibold text-[#244B3A]">{{ $stats['active'] }}</p>
                <p class="mt-3 text-xs text-[#5A6860]">Sedang diproses / dikerjakan</p>
            </x-card>
            <x-card padding="p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#5A6860]">Proyek Selesai</p>
                <p class="mt-2 font-heading text-3xl font-semibold text-[#1E6B4B]">{{ $stats['completed'] }}</p>
                <p class="mt-3 text-xs text-[#5A6860]">Taman selesai dibangun</p>
            </x-card>
            <x-card padding="p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#5A6860]">Menunggu Konfirmasi</p>
                <p class="mt-2 font-heading text-3xl font-semibold text-[#B45309]">{{ $stats['waiting'] }}</p>
                <p class="mt-3 text-xs text-[#5A6860]">Booking menunggu jadwal survei</p>
            </x-card>
        </div>

        {{-- Active Project Timeline Spotlight --}}
        @if (!empty($activeProject))
            <x-card class="border-[#D3E0D7] bg-white">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <x-badge variant="forest">Proyek Aktif Terkini</x-badge>
                        <h2 class="mt-2 font-heading text-xl font-semibold text-[#26332C]">Proyek #{{ $activeProject['id'] }} — {{ $activeProject['nama_klien'] ?? '' }}</h2>
                        <p class="mt-0.5 text-xs text-[#5A6860]">{{ $activeProject['alamat'] ?? '-' }} &middot; Status: <strong class="text-[#244B3A]">{{ $activeProject['status'] ?? '-' }}</strong></p>
                    </div>
                    <x-button :href="route('projects.show', $activeProject['id'])" variant="primary" size="sm">Buka Detail Proyek &rarr;</x-button>
                </div>
                <div class="mt-4">
                    <div class="flex justify-between text-xs font-semibold text-[#26332C]">
                        <span>Progres Pengerjaan</span>
                        <span>{{ $activePct }}%</span>
                    </div>
                    <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-[#E7EAE2]">
                        <div class="h-full rounded-full bg-[#244B3A]" style="width: {{ $activePct }}%"></div>
                    </div>
                </div>
            </x-card>
        @endif

        {{-- Payment Summary + Notifications --}}
        <div class="grid gap-6 lg:grid-cols-12">
            <x-card class="lg:col-span-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-heading text-lg font-semibold text-[#26332C]">Ringkasan Pembayaran</h2>
                    <a href="{{ route('payments.index') }}" class="text-xs font-semibold text-[#244B3A] hover:underline">Riwayat &amp; Invoice &rarr;</a>
                </div>
                <dl class="mt-4 grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-xl bg-[#ECF6F1] p-3">
                        <dt class="text-xs font-medium text-[#1E6B4B]">Lunas</dt>
                        <dd class="mt-1 font-heading text-2xl font-semibold text-[#1E6B4B]">{{ $stats['paid'] }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#FDF5E8] p-3">
                        <dt class="text-xs font-medium text-[#9A5813]">Verifikasi</dt>
                        <dd class="mt-1 font-heading text-2xl font-semibold text-[#9A5813]">{{ $stats['verifying_pay'] }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#F3F4F0] p-3">
                        <dt class="text-xs font-medium text-[#5A6860]">Belum Lunas</dt>
                        <dd class="mt-1 font-heading text-2xl font-semibold text-[#26332C]">{{ $stats['unpaid'] }}</dd>
                    </div>
                </dl>

                <h3 class="mt-6 text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Aksi Cepat</h3>
                <div class="mt-3 grid grid-cols-2 gap-2.5 text-xs font-semibold">
                    <a href="{{ route('wishlists.index') }}" class="rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] px-3.5 py-2.5 text-[#26332C] hover:border-[#8FAE91]">
                        Tema Favorit ({{ $wishlistCount }})
                    </a>
                    <a href="{{ route('notifications.index') }}" class="rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] px-3.5 py-2.5 text-[#26332C] hover:border-[#8FAE91]">
                        Notifikasi ({{ $unreadCount }} baru)
                    </a>
                    <a href="{{ route('chat.index') }}" class="rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] px-3.5 py-2.5 text-[#26332C] hover:border-[#8FAE91]">
                        Chat Konsultasi
                    </a>
                    <a href="{{ route('themes.compare') }}" class="rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] px-3.5 py-2.5 text-[#26332C] hover:border-[#8FAE91]">
                        Bandingkan Tema
                    </a>
                </div>
            </x-card>

            <x-card class="lg:col-span-7">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-heading text-lg font-semibold text-[#26332C]">Notifikasi Terbaru</h2>
                    <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-[#244B3A] hover:underline">Lihat semua &rarr;</a>
                </div>

                @if (empty($notifications))
                    <p class="mt-8 text-center text-sm text-[#5A6860]">Belum ada notifikasi aktivitas proyek.</p>
                @else
                    <ul class="mt-4 divide-y divide-[#E2E5DC]">
                        @foreach ($notifications as $n)
                            <li class="flex items-start justify-between gap-3 py-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        @if (empty($n['is_read']))
                                            <span class="h-2 w-2 rounded-full bg-[#B45309]" aria-label="Belum dibaca"></span>
                                        @endif
                                        <p class="text-sm font-semibold text-[#26332C]">{{ $n['title'] ?? 'Notifikasi' }}</p>
                                    </div>
                                    <p class="mt-0.5 text-xs text-[#5A6860]">{{ $n['body'] ?? '' }}</p>
                                    <p class="mt-1 text-[11px] text-[#84928A]">{{ $n['created_at'] ?? '' }}</p>
                                </div>
                                @if (!empty($n['link_url']))
                                    <x-button :href="$n['link_url']" variant="outline" size="sm">Buka</x-button>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        </div>

        {{-- Aktivitas Proyek Terbaru --}}
        <x-card>
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-heading text-lg font-semibold text-[#26332C]">Aktivitas Proyek Terbaru</h2>
                <a href="{{ route('projects.index') }}" class="text-xs font-semibold text-[#244B3A] hover:underline">Kelola semua proyek &rarr;</a>
            </div>

            @if (empty($projects))
                <div class="mt-5 rounded-2xl bg-[#F7F8F4] p-8 text-center">
                    <p class="font-heading text-base font-semibold text-[#26332C]">Belum ada proyek yang berjalan</p>
                    <p class="mt-1 text-xs text-[#5A6860]">Mulai dari simulasi SPK SAW 7 tema tropis atau jadwalkan survei lokasi bersama tim Mitra Rizki.</p>
                    <x-button :href="route('spk.index')" variant="cta" size="sm" class="mt-4">Mulai Simulasi SPK</x-button>
                </div>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E2E5DC] text-left text-sm">
                        <thead class="bg-[#F7F8F4] text-xs font-semibold uppercase tracking-wide text-[#5A6860]">
                            <tr>
                                <th class="px-4 py-3">Proyek</th>
                                <th class="px-4 py-3">Lokasi</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Progres</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFF1EB]">
                            @foreach ($projects as $p)
                                @php $pct = max(0, min(100, (int) round((float) ($p['progress'] ?? 0)))); @endphp
                                <tr class="hover:bg-[#F7F8F4]">
                                    <td class="px-4 py-3 font-semibold text-[#26332C]">#{{ $p['id'] }} — {{ $p['nama_klien'] ?? '' }}</td>
                                    <td class="px-4 py-3 text-xs text-[#5A6860]">{{ $p['alamat'] ?? '-' }}</td>
                                    <td class="px-4 py-3"><x-badge variant="sand">{{ $p['status'] ?? 'Menunggu Survei' }}</x-badge></td>
                                    <td class="px-4 py-3 text-xs font-semibold text-[#244B3A]">{{ $pct }}%</td>
                                    <td class="px-4 py-3 text-right">
                                        <x-button :href="route('projects.show', $p['id'])" variant="outline" size="sm">Detail</x-button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>

        {{-- Recommended Tropical Themes --}}
        @if (!empty($recommendedThemes))
            <section>
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3E6250]">Inspirasi Untuk Anda</p>
                        <h2 class="mt-1 font-heading text-xl font-semibold text-[#26332C]">Rekomendasi Tema Taman Tropis</h2>
                    </div>
                    <a href="{{ route('services.index') }}" class="text-xs font-semibold text-[#244B3A] hover:underline">Lihat semua 7 tema &rarr;</a>
                </div>
                <div class="mt-4 grid gap-5 sm:grid-cols-3">
                    @foreach ($recommendedThemes as $t)
                        <x-card padding="p-0 overflow-hidden flex flex-col" :hover="true">
                            <img src="{{ $api->themePhoto($t['theme_code'] ?? 'T01') }}" alt="{{ $t['theme_name'] }}" class="h-36 w-full object-cover" loading="lazy">
                            <div class="flex flex-1 flex-col p-4">
                                <x-badge variant="forest" class="w-fit">{{ $t['theme_code'] }}</x-badge>
                                <h3 class="mt-2 font-heading text-base font-semibold text-[#26332C]">{{ $t['theme_name'] }}</h3>
                                <p class="mt-1 flex-1 text-xs text-[#5A6860]">{{ $t['description'] ?? '' }}</p>
                                <a href="{{ route('themes.show', $t['theme_code']) }}" class="mt-3 text-xs font-semibold text-[#244B3A] hover:underline">Lihat detail &rarr;</a>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout>
