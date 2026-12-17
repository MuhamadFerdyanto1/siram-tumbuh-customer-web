<x-layout title="Proyek Saya — Siram Tumbuh">
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Proyek Saya'],
        ]" />

        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E2E5DC] pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#3E6250]">Pelacakan Proyek</p>
                <h1 class="mt-1 font-heading text-3xl font-semibold text-[#26332C]">Proyek Taman Saya</h1>
                <p class="mt-1.5 text-sm text-[#5A6860]">Pantau status survei, persetujuan desain 2D, pembayaran, dan laporan progres lapangan dari tim Mitra Rizki.</p>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <x-button variant="outline" size="sm" :href="route('spk.index')">Simulasi SPK</x-button>
                <x-button variant="cta" size="sm" :href="route('booking.create')">+ Pesan Taman Baru</x-button>
            </div>
        </div>

        @if ($apiError)
            <x-alert variant="error">{{ $apiError }}</x-alert>
        @endif

        @if (empty($projects))
            <x-empty-state
                title="Belum Ada Proyek Terdaftar"
                description="Anda belum memiliki pesanan proyek taman. Mulai dari simulasi SPK SAW 7 tema tropis atau langsung jadwalkan survei lokasi bersama tim Mitra Rizki."
            >
                <x-button variant="primary" :href="route('spk.index')">Coba SPK SAW</x-button>
                <x-button variant="cta" :href="route('booking.create')">Booking Survei</x-button>
            </x-empty-state>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($projects as $p)
                    @php
                        $pct = max(0, min(100, (int) round((float) ($p['progress'] ?? 0))));
                        $status = $p['status'] ?? 'Menunggu Survei';
                        $stLower = strtolower($status);
                        $badgeVariant = str_contains($stLower, 'selesai') ? 'success'
                            : (str_contains($stLower, 'batal') ? 'danger'
                            : (str_contains($stLower, 'lunas') || str_contains($stLower, 'progres') ? 'forest' : 'cta'));
                    @endphp
                    <x-card class="flex flex-col justify-between gap-5 transition-colors hover:border-[#8FAE91]">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-xs font-semibold tracking-wider text-[#5A6860]">PROYEK #{{ $p['id'] }}</span>
                                <x-badge :variant="$badgeVariant">{{ $status }}</x-badge>
                            </div>
                            <h2 class="mt-2.5 font-heading text-xl font-semibold text-[#26332C]">{{ $p['nama_klien'] ?? 'Proyek Taman' }}</h2>
                            <p class="mt-1 text-sm text-[#5A6860]">{{ $p['alamat'] ?? '-' }}</p>

                            <div class="mt-5 rounded-xl bg-[#F7F8F4] p-3.5 border border-[#E2E5DC]/80">
                                <div class="flex items-center justify-between text-xs font-semibold text-[#26332C]">
                                    <span>Progres Pengerjaan</span>
                                    <span class="tabular-nums text-[#244B3A]">{{ $pct }}%</span>
                                </div>
                                <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[#E2E5DC]">
                                    <div class="h-full rounded-full bg-[#244B3A] transition-all duration-300" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#E2E5DC] pt-4">
                            <a href="{{ route('chat.index', ['project_id' => $p['id']]) }}" class="text-xs font-semibold text-[#244B3A] hover:underline">
                                Chat Konsultasi Admin
                            </a>
                            <x-button variant="primary" size="sm" :href="route('projects.show', $p['id'])">
                                Lihat Detail &amp; Tracking
                            </x-button>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
