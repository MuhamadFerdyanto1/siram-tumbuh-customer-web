@props(['title' => 'Siram Tumbuh — Jasa Lanskap & Taman Tropis Pontianak'])
@php
    $user = session('customer_user');
    $unreadNotifCount = (int) ($unreadNotifCount ?? 0);
    $initials = $user ? strtoupper(mb_substr(trim((string) ($user['name'] ?? 'P')), 0, 2)) : '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F7F8F4] text-[#26332C] antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-xl focus:bg-[#244B3A] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 border-b border-[#E2E5DC] bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-[#26332C] group">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#244B3A] text-[#F7F8F4] transition-colors group-hover:bg-[#1A382B]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21V9m0 0C12 5 8 3 4 4c0 4 2 8 8 5zm0 0c0-4 4-6 8-5 0 4-2 8-8 5z" />
                    </svg>
                </span>
                <div>
                    <span class="block font-heading text-lg font-semibold leading-tight tracking-tight text-[#244B3A]">Siram Tumbuh</span>
                    <span class="block text-[11px] font-medium tracking-wide text-[#5A6860]">Mitra Rizki &middot; Pontianak</span>
                </div>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                @if ($user)
                    <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#ECF2EE] text-[#244B3A] font-semibold' : 'text-[#5A6860] hover:bg-[#F7F8F4] hover:text-[#244B3A]' }}">Dashboard</a>
                @else
                    <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'bg-[#ECF2EE] text-[#244B3A] font-semibold' : 'text-[#5A6860] hover:bg-[#F7F8F4] hover:text-[#244B3A]' }}">Beranda</a>
                @endif
                <a href="{{ route('services.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('services.*') || request()->routeIs('themes.*') ? 'bg-[#ECF2EE] text-[#244B3A] font-semibold' : 'text-[#5A6860] hover:bg-[#F7F8F4] hover:text-[#244B3A]' }}">Katalog &amp; Tema</a>
                <a href="{{ route('spk.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('spk.*') ? 'bg-[#ECF2EE] text-[#244B3A] font-semibold' : 'text-[#5A6860] hover:bg-[#F7F8F4] hover:text-[#244B3A]' }}">Rekomendasi SPK</a>
                @if ($user)
                    <a href="{{ route('projects.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('projects.*') ? 'bg-[#ECF2EE] text-[#244B3A] font-semibold' : 'text-[#5A6860] hover:bg-[#F7F8F4] hover:text-[#244B3A]' }}">Proyek</a>
                    <a href="{{ route('payments.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('payments.*') ? 'bg-[#ECF2EE] text-[#244B3A] font-semibold' : 'text-[#5A6860] hover:bg-[#F7F8F4] hover:text-[#244B3A]' }}">Pembayaran</a>
                    <a href="{{ route('wishlists.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('wishlists.*') ? 'bg-[#ECF2EE] text-[#244B3A] font-semibold' : 'text-[#5A6860] hover:bg-[#F7F8F4] hover:text-[#244B3A]' }}">Favorit</a>
                    <a href="{{ route('chat.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('chat.*') ? 'bg-[#ECF2EE] text-[#244B3A] font-semibold' : 'text-[#5A6860] hover:bg-[#F7F8F4] hover:text-[#244B3A]' }}">Konsultasi</a>
                @endif
            </nav>

            <div class="hidden items-center gap-2.5 lg:flex">
                @if ($user)
                    <a href="{{ route('notifications.index') }}" class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E2E5DC] text-[#244B3A] transition-colors hover:bg-[#F7F8F4]" aria-label="Notifikasi{{ $unreadNotifCount > 0 ? ' (' . $unreadNotifCount . ' belum dibaca)' : '' }}">
                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 1 1-6 0" />
                        </svg>
                        @if ($unreadNotifCount > 0)
                            <span class="absolute -top-1 -right-1 inline-flex min-w-5 items-center justify-center rounded-full bg-[#B45309] px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $unreadNotifCount > 99 ? '99+' : $unreadNotifCount }}</span>
                        @endif
                    </a>
                    <x-button :href="route('booking.create')" variant="cta" size="sm">Booking Survei</x-button>
                    <a href="{{ route('profile.show') }}" class="inline-flex items-center gap-2 rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] px-2.5 py-1.5 text-xs font-semibold text-[#26332C] transition-colors hover:border-[#8FAE91]">
                        <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#244B3A] text-[10px] font-bold text-white">{{ $initials }}</span>
                        <span class="max-w-[110px] truncate">{{ $user['name'] ?? 'Profil' }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg px-2.5 py-2 text-xs font-medium text-[#5A6860] transition-colors hover:bg-[#F3F4F0] hover:text-[#26332C]">Keluar</button>
                    </form>
                @else
                    <x-button :href="route('login')" variant="outline" size="sm">Masuk</x-button>
                    <x-button :href="route('spk.index')" variant="primary" size="sm">Simulasi SPK</x-button>
                @endif
            </div>

            <button type="button" id="mobile-menu-toggle" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-[#E2E5DC] text-[#244B3A] lg:hidden" aria-label="Buka menu navigasi" aria-expanded="false">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden border-t border-[#E2E5DC] bg-white px-4 py-4 lg:hidden">
            <div class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Beranda</a>
                <a href="{{ route('services.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Katalog &amp; 7 Tema</a>
                <a href="{{ route('spk.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Rekomendasi SPK SAW</a>
                <a href="{{ route('themes.compare') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Bandingkan Tema</a>
                @if ($user)
                    <div class="my-1.5 border-t border-[#E2E5DC]"></div>
                    <a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Dashboard</a>
                    <a href="{{ route('booking.create') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-[#B45309] hover:bg-[#FDF3E7]">+ Booking Survei</a>
                    <a href="{{ route('projects.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Proyek Saya</a>
                    <a href="{{ route('payments.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Pembayaran &amp; Invoice</a>
                    <a href="{{ route('wishlists.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Tema Favorit</a>
                    <a href="{{ route('notifications.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">
                        <span>Notifikasi</span>
                        @if ($unreadNotifCount > 0)
                            <span class="rounded-full bg-[#B45309] px-2 py-0.5 text-xs font-bold text-white">{{ $unreadNotifCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('chat.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Konsultasi</a>
                    <a href="{{ route('profile.show') }}" class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#26332C] hover:bg-[#F7F8F4]">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-[#E2E5DC] pt-3">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-[#F3F4F0] px-4 py-2.5 text-sm font-semibold text-[#26332C]">Keluar ({{ $user['name'] ?? '' }})</button>
                    </form>
                @else
                    <div class="mt-2 grid grid-cols-2 gap-2 border-t border-[#E2E5DC] pt-3">
                        <x-button :href="route('login')" variant="outline" size="sm">Masuk</x-button>
                        <x-button :href="route('register')" variant="primary" size="sm">Daftar</x-button>
                    </div>
                @endif
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @if (session('success') || session('error'))
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8">
                @if (session('success'))
                    <x-alert variant="success">{{ session('success') }}</x-alert>
                @endif
                @if (session('error'))
                    <x-alert variant="error">{{ session('error') }}</x-alert>
                @endif
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="mt-20 border-t border-[#E2E5DC] bg-[#244B3A] text-[#E6ECE8]">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-12 lg:px-8">
            <div class="md:col-span-5">
                <p class="font-heading text-xl font-semibold text-white">Siram Tumbuh — Mitra Rizki</p>
                <p class="mt-3 max-w-md text-sm leading-relaxed text-[#C5D4CB]">
                    Studio lanskap &amp; jasa pembuatan taman tropis profesional di Pontianak, Kalimantan Barat. Merancang ruang hijau adaptif iklim khatulistiwa dan lahan gambut dengan estimasi transparan.
                </p>
                <p class="mt-4 text-xs text-[#9BB3A6]">Pontianak &amp; Kubu Raya, Kalimantan Barat</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="https://wa.me/62895618164691" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-white/20">
                        <span>WhatsApp</span>
                        <span class="font-normal text-[#D9C5A1]">+62 895-6181-64691</span>
                    </a>
                    <a href="https://www.instagram.com/mitra_rizki?evlk=MW44dm5zaTdyY2pxaw==" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-white/20">
                        <span>Instagram</span>
                        <span class="font-normal text-[#D9C5A1]">@mitra_rizki</span>
                    </a>
                    <a href="https://www.tiktok.com/@tukang_taman_pontianak?_r=1&amp;_t=ZS-9CJevi2vOho" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-white/20">
                        <span>TikTok</span>
                        <span class="font-normal text-[#D9C5A1]">@tukang_taman_pontianak</span>
                    </a>
                </div>
            </div>
            <div class="md:col-span-3">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#D9C5A1]">Eksplorasi</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('services.index') }}" class="hover:text-white">Katalog &amp; 7 Tema Tropis</a></li>
                    <li><a href="{{ route('spk.index') }}" class="hover:text-white">Simulasi SPK SAW</a></li>
                    <li><a href="{{ route('themes.compare') }}" class="hover:text-white">Bandingkan Tema</a></li>
                    <li><a href="{{ route('home') }}#faq" class="hover:text-white">Pertanyaan Umum (FAQ)</a></li>
                </ul>
            </div>
            <div class="md:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#D9C5A1]">Layanan Pelanggan</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('booking.create') }}" class="hover:text-white">Jadwalkan Survei Lokasi</a></li>
                    <li><a href="{{ route('projects.index') }}" class="hover:text-white">Pantau Progres Proyek</a></li>
                    <li><a href="{{ route('payments.index') }}" class="hover:text-white">Riwayat Pembayaran &amp; Invoice</a></li>
                    <li><a href="{{ route('chat.index') }}" class="hover:text-white">Konsultasi Langsung Admin</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-5 text-xs text-[#9BB3A6] sm:px-6 lg:px-8">
                <span>&copy; {{ date('Y') }} Siram Tumbuh — Mitra Rizki Pontianak.</span>
                <span>Platform Layanan Lanskap Tropis Terintegrasi</span>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-toggle')?.addEventListener('click', function () {
            const menu = document.getElementById('mobile-menu');
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', String(!expanded));
            menu?.classList.toggle('hidden');
        });
    </script>
</body>
</html>
