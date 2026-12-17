<x-layout title="Pusat Notifikasi — Siram Tumbuh">
    @php
        $unreadItems = array_values(array_filter($notifications, fn($n) => empty($n['is_read'])));
        $readItems   = array_values(array_filter($notifications, fn($n) => !empty($n['is_read'])));
    @endphp

    <div class="mx-auto max-w-4xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Pusat Notifikasi'],
        ]" />

        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E2E5DC] pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#3E6250]">Pembaruan Aktivitas</p>
                <h1 class="mt-1 font-heading text-3xl font-semibold text-[#26332C]">Pusat Notifikasi</h1>
                <p class="mt-1.5 text-sm text-[#5A6860]">Pembaruan otomatis untuk booking, jadwal survei, desain &amp; revisi, pembayaran, progres lapangan, dan chat admin.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('notifications.index', ['filter' => 'all']) }}" class="rounded-full px-3.5 py-2 text-xs font-semibold transition-colors {{ $filter === 'all' ? 'bg-[#244B3A] text-white' : 'border border-[#E2E5DC] bg-white text-[#26332C] hover:bg-[#F7F8F4]' }}">
                    Semua
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="rounded-full px-3.5 py-2 text-xs font-semibold transition-colors {{ $filter === 'unread' ? 'bg-[#244B3A] text-white' : 'border border-[#E2E5DC] bg-white text-[#26332C] hover:bg-[#F7F8F4]' }}">
                    Belum Dibaca ({{ $unreadCount }})
                </a>
                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        <x-button type="submit" variant="outline" size="sm">Tandai Semua Dibaca</x-button>
                    </form>
                @endif
            </div>
        </div>

        @if ($apiError)
            <x-alert variant="error">{{ $apiError }}</x-alert>
        @endif

        @if (empty($notifications))
            <x-empty-state
                title="Tidak Ada Notifikasi"
                :description="$filter === 'unread' ? 'Semua notifikasi Anda sudah dibaca.' : 'Notifikasi akan muncul otomatis saat ada pembaruan survei, desain 2D, pembayaran, atau pesan baru.'"
            >
                <x-button variant="primary" size="sm" :href="route('dashboard')">Kembali ke Dashboard</x-button>
            </x-empty-state>
        @else
            <div class="space-y-6">
                @if (!empty($unreadItems))
                    <section aria-label="Notifikasi Belum Dibaca">
                        <div class="mb-3 flex items-center justify-between">
                            <h2 class="text-xs font-semibold uppercase tracking-[0.14em] text-[#B45309]">
                                Belum Dibaca ({{ count($unreadItems) }})
                            </h2>
                        </div>
                        <x-card padding="p-0 overflow-hidden">
                            <ul class="divide-y divide-[#E2E5DC]">
                                @foreach ($unreadItems as $n)
                                    <li class="flex flex-wrap items-start justify-between gap-4 bg-[#ECF2EE]/45 p-5">
                                        <div class="max-w-2xl">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="h-2 w-2 rounded-full bg-[#B45309]" aria-hidden="true"></span>
                                                <x-badge variant="cta">Baru</x-badge>
                                                <h3 class="font-heading text-base font-semibold text-[#26332C]">{{ $n['title'] ?? 'Notifikasi' }}</h3>
                                            </div>
                                            <p class="mt-1.5 text-sm text-[#4C5951]">{{ $n['body'] ?? '' }}</p>
                                            <p class="mt-2 text-xs text-[#5A6860]">{{ $n['created_at'] ?? '' }}</p>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            @if (!empty($n['link_url']))
                                                <x-button variant="primary" size="sm" :href="$n['link_url']">Buka Halaman</x-button>
                                            @endif
                                            <form method="POST" action="{{ route('notifications.read', $n['id']) }}">
                                                @csrf
                                                <x-button type="submit" variant="outline" size="sm">Tandai Dibaca</x-button>
                                            </form>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </x-card>
                    </section>
                @endif

                @if (!empty($readItems))
                    <section aria-label="Riwayat Notifikasi Terbaca">
                        <div class="mb-3">
                            <h2 class="text-xs font-semibold uppercase tracking-[0.14em] text-[#5A6860]">
                                Riwayat Terbaca ({{ count($readItems) }})
                            </h2>
                        </div>
                        <x-card padding="p-0 overflow-hidden">
                            <ul class="divide-y divide-[#E2E5DC]">
                                @foreach ($readItems as $n)
                                    <li class="flex flex-wrap items-start justify-between gap-4 bg-white p-5">
                                        <div class="max-w-2xl">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <x-badge variant="neutral">Dibaca</x-badge>
                                                <h3 class="font-heading text-base font-semibold text-[#26332C]">{{ $n['title'] ?? 'Notifikasi' }}</h3>
                                            </div>
                                            <p class="mt-1.5 text-sm text-[#5A6860]">{{ $n['body'] ?? '' }}</p>
                                            <p class="mt-2 text-xs text-[#5A6860]/80">{{ $n['created_at'] ?? '' }}</p>
                                        </div>
                                        @if (!empty($n['link_url']))
                                            <x-button variant="outline" size="sm" :href="$n['link_url']">Buka Halaman</x-button>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </x-card>
                    </section>
                @endif
            </div>
        @endif
    </div>
</x-layout>
