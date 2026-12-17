<x-layout title="Riwayat Pembayaran &amp; Invoice — Siram Tumbuh">
    @php
        $totalPaidAmount = 0;
        $verifyingCount  = 0;
        $paidTxCount     = 0;
        foreach ($payments as $item) {
            $stItem = strtolower((string) ($item['status'] ?? 'pending'));
            if ($stItem === 'paid') {
                $totalPaidAmount += (float) ($item['amount'] ?? 0);
                $paidTxCount++;
            } elseif ($stItem === 'verifying') {
                $verifyingCount++;
            }
        }
    @endphp

    <div class="mx-auto max-w-6xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Pembayaran & Invoice'],
        ]" />

        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E2E5DC] pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#3E6250]">Keuangan &amp; Tagihan</p>
                <h1 class="mt-1 font-heading text-3xl font-semibold text-[#26332C]">Riwayat Pembayaran &amp; Invoice</h1>
                <p class="mt-1.5 text-sm text-[#5A6860]">Pantau seluruh transaksi Midtrans maupun transfer manual Anda serta unduh Invoice PDF resmi Mitra Rizki.</p>
            </div>
            <x-button variant="outline" size="sm" :href="route('projects.index')">Lihat Proyek Saya</x-button>
        </div>

        @if ($apiError)
            <x-alert variant="error">{{ $apiError }}</x-alert>
        @endif

        {{-- Ringkasan Pembayaran --}}
        <div class="grid gap-4 sm:grid-cols-3">
            <x-card padding="p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6860]">Total Pembayaran Lunas</p>
                <p class="mt-2 font-heading text-2xl font-semibold tabular-nums text-[#244B3A]">
                    Rp {{ number_format($totalPaidAmount, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-[#5A6860]">{{ $paidTxCount }} transaksi terverifikasi</p>
            </x-card>
            <x-card padding="p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6860]">Menunggu Verifikasi</p>
                <p class="mt-2 font-heading text-2xl font-semibold tabular-nums text-[#B45309]">{{ $verifyingCount }}</p>
                <p class="mt-1 text-xs text-[#5A6860]">Bukti transfer sedang dicek admin</p>
            </x-card>
            <x-card padding="p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6860]">Total Riwayat Transaksi</p>
                <p class="mt-2 font-heading text-2xl font-semibold tabular-nums text-[#26332C]">{{ count($payments) }}</p>
                <p class="mt-1 text-xs text-[#5A6860]">Midtrans Snap &amp; transfer manual</p>
            </x-card>
        </div>

        <x-card padding="p-0 overflow-hidden">
            @if (empty($payments))
                <div class="p-10 text-center">
                    <h2 class="font-heading text-lg font-semibold text-[#26332C]">Belum Ada Transaksi Pembayaran</h2>
                    <p class="mx-auto mt-1.5 max-w-md text-sm text-[#5A6860]">Transaksi pembayaran via Midtrans atau transfer manual yang Anda lakukan dari halaman detail proyek akan tercatat otomatis di sini.</p>
                    <div class="mt-5">
                        <x-button variant="primary" size="sm" :href="route('projects.index')">Buka Daftar Proyek</x-button>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E2E5DC] text-left text-sm">
                        <thead class="bg-[#F7F8F4] text-xs font-semibold uppercase tracking-wider text-[#5A6860]">
                            <tr>
                                <th class="px-5 py-3.5">No. Invoice / Transaksi</th>
                                <th class="px-5 py-3.5">Proyek</th>
                                <th class="px-5 py-3.5">Tanggal</th>
                                <th class="px-5 py-3.5">Metode</th>
                                <th class="px-5 py-3.5 text-right">Jumlah</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E5DC]/70 bg-white">
                            @foreach ($payments as $pay)
                                @php
                                    $st = strtolower((string) ($pay['status'] ?? 'pending'));
                                    $badgeVariant = match ($st) {
                                        'paid'      => 'success',
                                        'verifying' => 'warning',
                                        'failed', 'expired', 'cancelled' => 'danger',
                                        default     => 'neutral',
                                    };
                                    $stLabel = match ($st) {
                                        'paid'      => 'Lunas',
                                        'verifying' => 'Verifikasi Admin',
                                        'failed'    => 'Gagal',
                                        'expired'   => 'Kedaluwarsa',
                                        'cancelled' => 'Dibatalkan',
                                        default     => 'Menunggu Bayar',
                                    };
                                    $proofUrl = $api->mediaUrl($pay['proof_url'] ?? null);
                                @endphp
                                <tr class="hover:bg-[#F7F8F4]/70 transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="font-mono text-xs font-semibold text-[#26332C]">{{ $pay['invoice_number'] ?? '-' }}</div>
                                        <div class="font-mono text-[11px] text-[#5A6860]">{{ $pay['order_id'] ?? '-' }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="{{ route('projects.show', $pay['project_id']) }}" class="font-semibold text-[#244B3A] hover:underline">
                                            Proyek #{{ $pay['project_id'] }}
                                        </a>
                                        <div class="text-xs text-[#5A6860]">{{ $pay['nama_klien'] ?? '' }}</div>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-[#5A6860] whitespace-nowrap">{{ $pay['paid_at'] ?? $pay['created_at'] ?? '-' }}</td>
                                    <td class="px-5 py-4 text-xs font-semibold text-[#26332C] whitespace-nowrap">{{ strtoupper(str_replace('_', ' ', (string) ($pay['method'] ?? '-'))) }}</td>
                                    <td class="px-5 py-4 text-right font-heading text-sm font-semibold tabular-nums text-[#26332C] whitespace-nowrap">
                                        Rp {{ number_format((float) ($pay['amount'] ?? 0), 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <x-badge :variant="$badgeVariant">{{ $stLabel }}</x-badge>
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            @if ($proofUrl)
                                                <a href="{{ $proofUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-[#E2E5DC] px-2.5 py-1.5 text-xs font-semibold text-[#26332C] hover:bg-[#F7F8F4]">Bukti</a>
                                            @endif
                                            <x-button variant="primary" size="sm" :href="route('payments.invoice', $pay['id'])">Invoice PDF</x-button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>
    </div>
</x-layout>
