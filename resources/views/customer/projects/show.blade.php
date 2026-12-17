<x-layout :title="'Proyek #' . ($project['id'] ?? '') . ' — Siram Tumbuh'">
    @php
        $pct          = max(0, min(100, (int) round((float) ($project['progress'] ?? 0))));
        $projStatus   = $project['status'] ?? 'Menunggu Survei';
        $designStatus = $survey['desain_2d_status'] ?? 'pending';
        $fotoLokasi   = $api->mediaUrl($survey['foto_lokasi'] ?? null);
        $desainUrl    = $api->mediaUrl($survey['desain_2d_url'] ?? $survey['desain_2d'] ?? null);
        $buktiBayar   = $api->mediaUrl($project['bukti_pembayaran'] ?? null);

        $statusLower  = strtolower($projStatus);
        $payStatus    = str_contains($statusLower, 'lunas') || str_contains($statusLower, 'selesai')
            ? 'Lunas'
            : (str_contains($statusLower, 'verifikasi') ? 'Menunggu Verifikasi' : 'Belum Lunas');
        $designLabel  = match ($designStatus) {
            'approved'           => 'Disetujui',
            'revision_requested' => 'Revisi Diminta',
            'uploaded'           => 'Tersedia — Menunggu Persetujuan',
            default              => $desainUrl ? 'Menunggu Persetujuan' : 'Menunggu Desain',
        };
        $surveyLabel  = !empty($timeline['survei']) ? 'Terjadwal (' . $timeline['survei'] . ')' : 'Menunggu Jadwal';
        $workLabel    = $pct >= 100 ? 'Selesai (100%)' : ($pct > 0 ? "Berjalan ({$pct}%)" : 'Belum Dimulai');

        // 6-stage visual progress stepper
        $stepDone = [
            1 => true,
            2 => !empty($timeline['survei']) || $desainUrl || $pct > 0,
            3 => $designStatus === 'approved',
            4 => $payStatus === 'Lunas',
            5 => $pct > 0,
            6 => $pct >= 100 || str_contains($statusLower, 'selesai'),
        ];

        // Contextual Next Action message so customer never has to guess
        $nextAction = match (true) {
            $stepDone[6] => 'Proyek taman Anda telah selesai! Terima kasih telah mempercayakan lahan Anda kepada Mitra Rizki.',
            $desainUrl && $designStatus !== 'approved' => 'Desain 2D sudah tersedia — tinjau gambar di bawah lalu pilih Setujui Desain atau Minta Revisi.',
            $totalRab > 0 && $payStatus === 'Belum Lunas' => 'Rincian RAB resmi telah tersedia — selesaikan pembayaran melalui Midtrans atau unggah bukti transfer.',
            $payStatus === 'Menunggu Verifikasi' => 'Bukti pembayaran Anda sedang diverifikasi admin Mitra Rizki.',
            empty($timeline['survei']) => 'Pesanan Anda diterima. Tim Mitra Rizki segera menghubungi Anda untuk konfirmasi jadwal survei.',
            default => 'Proyek sedang berjalan. Pantau galeri progres harian dan gunakan Chat Konsultasi bila ada pertanyaan.',
        };
    @endphp

    <div class="mx-auto max-w-6xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-breadcrumb :items="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => 'Proyek Saya', 'url' => route('projects.index')],
                ['label' => 'Proyek #' . ($project['id'] ?? '')],
            ]" />
            <div class="flex flex-wrap gap-2">
                <x-button :href="route('payments.index')" variant="outline" size="sm">Riwayat Invoice</x-button>
                <x-button :href="route('chat.index', ['project_id' => $project['id']])" variant="primary" size="sm">Chat Proyek Ini</x-button>
            </div>
        </div>

        {{-- Next Action Guidance Banner --}}
        <div class="rounded-2xl border border-[#E4D7BE] bg-[#F2EDE3] px-5 py-4 text-sm text-[#26332C]">
            <span class="text-xs font-semibold uppercase tracking-wide text-[#6B4E23]">Langkah Berikutnya:</span>
            <p class="mt-0.5 font-medium">{{ $nextAction }}</p>
        </div>

        {{-- Overview & 6-Step Visual Timeline --}}
        <x-card>
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-semibold text-[#5A6860]">PROYEK #{{ $project['id'] }}</span>
                        <x-badge variant="cta">{{ $projStatus }}</x-badge>
                        @if (!empty($survey['theme_code']))
                            <x-badge variant="forest">Tema {{ $survey['theme_code'] }}</x-badge>
                        @endif
                    </div>
                    <h1 class="mt-2 font-heading text-2xl font-semibold text-[#26332C] sm:text-3xl">{{ $project['nama_klien'] ?? '' }}</h1>
                    <p class="mt-1 text-sm text-[#5A6860]">{{ $project['alamat'] ?? '-' }} &middot; {{ $project['telepon'] ?? '-' }}</p>
                </div>
                <div class="min-w-[210px]">
                    <div class="flex justify-between text-xs font-semibold text-[#26332C]">
                        <span>Progres Pengerjaan</span>
                        <span class="text-[#244B3A]">{{ $pct }}%</span>
                    </div>
                    <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-[#E7EAE2]">
                        <div class="h-full rounded-full bg-[#244B3A]" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            </div>

            {{-- 6-Stage Stepper --}}
            <ol class="mt-6 grid grid-cols-2 gap-2.5 border-t border-[#E2E5DC] pt-5 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ([
                    1 => ['Booking', 'Diterima'],
                    2 => ['Survei', $surveyLabel],
                    3 => ['Desain 2D', $designLabel],
                    4 => ['Pembayaran', $payStatus],
                    5 => ['Pengerjaan', $workLabel],
                    6 => ['Selesai', $stepDone[6] ? 'Tuntas' : 'Menunggu'],
                ] as $num => [$stageName, $stageSub])
                    <li class="rounded-xl border {{ $stepDone[$num] ? 'border-[#244B3A]/40 bg-[#ECF2EE]/70' : 'border-[#E2E5DC] bg-[#F7F8F4]' }} p-3">
                        <div class="flex items-center gap-2">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full text-[10px] font-bold {{ $stepDone[$num] ? 'bg-[#244B3A] text-white' : 'bg-[#E2E5DC] text-[#5A6860]' }}">{{ $num }}</span>
                            <span class="text-xs font-semibold text-[#26332C]">{{ $stageName }}</span>
                        </div>
                        <p class="mt-1.5 text-[11px] text-[#5A6860]">{{ $stageSub }}</p>
                    </li>
                @endforeach
            </ol>
        </x-card>

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Left Column: Design Revision, Location Docs, RAB --}}
            <div class="space-y-6 lg:col-span-7">
                <x-card>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-heading text-xl font-semibold text-[#26332C]">Desain 2D &amp; Revisi Desain</h2>
                        <x-badge variant="{{ $designStatus === 'approved' ? 'success' : ($designStatus === 'revision_requested' ? 'danger' : 'sand') }}">
                            {{ $designLabel }}
                        </x-badge>
                    </div>

                    @if ($desainUrl)
                        <div class="mt-4">
                            <p class="mb-2 text-xs font-medium text-[#5A6860]">Desain Versi Aktif:</p>
                            <a href="{{ $desainUrl }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ $desainUrl }}" alt="Desain 2D Taman" class="max-h-80 w-full rounded-2xl border border-[#E2E5DC] object-cover">
                            </a>
                        </div>
                    @else
                        <p class="mt-3 text-sm text-[#5A6860]">Admin Mitra Rizki belum mengunggah file desain 2D untuk proyek ini.</p>
                    @endif

                    @if ($designStatus !== 'approved')
                        <div class="mt-5 grid gap-4 border-t border-[#E2E5DC] pt-5 sm:grid-cols-2">
                            <div class="rounded-2xl border border-[#D3E0D7] bg-[#ECF2EE]/55 p-4">
                                <h3 class="text-sm font-semibold text-[#26332C]">Setujui Desain</h3>
                                <p class="mt-1 text-xs text-[#5A6860]">Jika tata letak &amp; pilihan tanaman sudah sesuai, setujui untuk lanjut ke pengerjaan.</p>
                                <form method="POST" action="{{ route('projects.approve-design', $project['id']) }}" class="mt-3">
                                    @csrf
                                    <x-button type="submit" variant="primary" size="sm" class="w-full">Setujui Desain 2D</x-button>
                                </form>
                            </div>

                            <div class="rounded-2xl border border-[#F0D6AE] bg-[#FDF5E8]/60 p-4">
                                <h3 class="text-sm font-semibold text-[#26332C]">Minta Revisi Desain</h3>
                                <form method="POST" action="{{ route('projects.request-revision', $project['id']) }}" class="mt-2 space-y-2">
                                    @csrf
                                    <label for="revision-notes" class="sr-only">Catatan revisi desain</label>
                                    <textarea id="revision-notes" name="notes" rows="2" required minlength="5" placeholder="Jelaskan bagian desain yang ingin diubah..." class="field-input !mt-0 !text-xs">{{ old('notes') }}</textarea>
                                    @error('notes') <p class="text-xs text-[#B91C1C]">{{ $message }}</p> @enderror
                                    <x-button type="submit" variant="cta" size="sm" class="w-full">Kirim Permintaan Revisi</x-button>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (!empty($revisions))
                        <div class="mt-5 border-t border-[#E2E5DC] pt-4">
                            <h3 class="text-xs font-semibold uppercase tracking-wide text-[#3E6250]">Riwayat Seluruh Versi Desain ({{ count($revisions) }} Versi)</h3>
                            <div class="mt-3 space-y-3">
                                @foreach ($revisions as $rev)
                                    @php $revUrl = $api->mediaUrl($rev['design_url'] ?? null); @endphp
                                    <div class="rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] p-3.5 text-xs">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="font-semibold text-[#26332C]">Versi {{ $rev['version'] }} &middot; {{ $rev['created_at'] ?? '' }}</span>
                                            <x-badge variant="{{ $rev['status'] === 'approved' ? 'success' : ($rev['status'] === 'revision_requested' ? 'danger' : 'neutral') }}">{{ $rev['status'] }}</x-badge>
                                        </div>
                                        @if (!empty($rev['admin_notes']))
                                            <p class="mt-1.5 text-[#5A6860]"><strong>Admin:</strong> {{ $rev['admin_notes'] }}</p>
                                        @endif
                                        @if (!empty($rev['customer_notes']))
                                            <p class="mt-1.5 font-medium text-[#B91C1C]"><strong>Catatan Revisi Anda:</strong> {{ $rev['customer_notes'] }}</p>
                                        @endif
                                        @if ($revUrl)
                                            <a href="{{ $revUrl }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block font-semibold text-[#244B3A] hover:underline">
                                                Buka File Desain Versi {{ $rev['version'] }} &rarr;
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </x-card>

                <x-card>
                    <h2 class="font-heading text-xl font-semibold text-[#26332C]">Dokumen &amp; Foto Kondisi Lahan</h2>
                    @if ($fotoLokasi)
                        <img src="{{ $fotoLokasi }}" alt="Foto Lokasi Proyek" class="mt-3 max-h-56 w-full rounded-2xl border border-[#E2E5DC] object-cover">
                    @endif
                    <form method="POST" action="{{ route('projects.upload-location', $project['id']) }}" enctype="multipart/form-data" class="mt-3 flex flex-wrap items-center gap-3">
                        @csrf
                        <input type="file" name="foto" accept="image/*" required class="text-xs text-[#5A6860]">
                        <x-button type="submit" variant="outline" size="sm">Unggah / Perbarui Foto Lokasi</x-button>
                    </form>
                </x-card>

                <x-card>
                    <h2 class="font-heading text-xl font-semibold text-[#26332C]">Rincian Anggaran Biaya (RAB)</h2>
                    @if (!empty($rabItems))
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#E2E5DC] text-left text-xs">
                                <thead class="bg-[#F7F8F4] font-semibold text-[#26332C]">
                                    <tr>
                                        <th class="px-3 py-2.5">Item</th>
                                        <th class="px-3 py-2.5">Qty</th>
                                        <th class="px-3 py-2.5 text-right">Harga</th>
                                        <th class="px-3 py-2.5 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#EFF1EB]">
                                    @foreach ($rabItems as $item)
                                        @php $sub = ((float) ($item['qty'] ?? 0)) * ((float) ($item['harga'] ?? 0)); @endphp
                                        <tr>
                                            <td class="px-3 py-2.5 font-medium text-[#26332C]">{{ $item['nama'] ?? '-' }}</td>
                                            <td class="px-3 py-2.5 text-[#5A6860]">{{ $item['qty'] ?? 0 }} {{ $item['satuan'] ?? '' }}</td>
                                            <td class="px-3 py-2.5 text-right text-[#5A6860]">Rp {{ number_format((float) ($item['harga'] ?? 0), 0, ',', '.') }}</td>
                                            <td class="px-3 py-2.5 text-right font-semibold text-[#26332C]">Rp {{ number_format($sub, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-[#ECF2EE] font-bold text-[#244B3A]">
                                        <td colspan="3" class="px-3 py-2.5 text-right">Total RAB</td>
                                        <td class="px-3 py-2.5 text-right">Rp {{ number_format($totalRab, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <p class="mt-2 text-sm text-[#5A6860]">Rincian RAB resmi akan diisi oleh Admin Mitra Rizki setelah survei lokasi.</p>
                    @endif
                </x-card>
            </div>

            {{-- Right Column: Payment, Status History, Progress Gallery --}}
            <div class="space-y-6 lg:col-span-5">
                <x-card>
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-heading text-xl font-semibold text-[#26332C]">Pembayaran Proyek</h2>
                        <a href="{{ route('payments.index') }}" class="text-xs font-semibold text-[#244B3A] hover:underline">Invoice &rarr;</a>
                    </div>
                    <p class="mt-1.5 text-sm text-[#5A6860]">Total Tagihan RAB: <strong class="text-[#244B3A]">Rp {{ number_format($totalRab, 0, ',', '.') }}</strong></p>

                    @if ($totalRab > 0)
                        <form method="POST" action="{{ route('projects.pay', $project['id']) }}" class="mt-4">
                            @csrf
                            <x-button type="submit" variant="cta" size="md" class="w-full">Bayar Online via Midtrans</x-button>
                        </form>
                    @endif

                    <div class="mt-5 border-t border-[#E2E5DC] pt-4">
                        <h3 class="text-sm font-semibold text-[#26332C]">Atau Unggah Bukti Transfer Manual</h3>
                        @if ($buktiBayar)
                            <a href="{{ $buktiBayar }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block text-xs font-semibold text-[#244B3A] hover:underline">
                                Lihat bukti pembayaran yang sudah diunggah &rarr;
                            </a>
                        @endif
                        <form method="POST" action="{{ route('projects.upload-payment', $project['id']) }}" enctype="multipart/form-data" class="mt-3 space-y-2.5">
                            @csrf
                            <input type="file" name="bukti" accept="image/*,.pdf" required class="block w-full text-xs text-[#5A6860]">
                            <x-button type="submit" variant="outline" size="sm" class="w-full">Unggah Bukti Transfer</x-button>
                        </form>
                    </div>
                </x-card>

                <x-card>
                    <h2 class="font-heading text-lg font-semibold text-[#26332C]">Riwayat Perubahan Status</h2>
                    @if (empty($statusLogs))
                        <p class="mt-2 text-xs text-[#5A6860]">Riwayat perubahan status proyek akan tercatat otomatis di sini.</p>
                    @else
                        <ol class="mt-3 space-y-3 border-l-2 border-[#D3E0D7] pl-4 text-xs">
                            @foreach ($statusLogs as $log)
                                <li>
                                    <p class="font-semibold text-[#26332C]">{{ $log['new_status'] }}</p>
                                    @if (!empty($log['notes']))
                                        <p class="text-[#5A6860]">{{ $log['notes'] }}</p>
                                    @endif
                                    <p class="text-[11px] text-[#84928A]">{{ $log['created_at'] ?? '' }}</p>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </x-card>

                <x-card>
                    <h2 class="font-heading text-lg font-semibold text-[#26332C]">Galeri Progres Harian ({{ count($progressUpdates) }})</h2>
                    @if (empty($progressUpdates))
                        <p class="mt-2 text-sm text-[#5A6860]">Belum ada laporan progres lapangan yang dipublikasikan.</p>
                    @else
                        <div class="mt-4 space-y-4">
                            @foreach ($progressUpdates as $upd)
                                <div class="rounded-xl border border-[#E2E5DC] bg-[#F7F8F4] p-3.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-semibold text-[#244B3A]">Progres {{ $upd['progress_percentage'] ?? 0 }}%</span>
                                        <span class="text-[#5A6860]">{{ $upd['created_at'] ?? '' }}</span>
                                    </div>
                                    <p class="mt-1.5 text-sm text-[#26332C]">{{ $upd['description'] ?? $upd['notes'] ?? $upd['catatan'] ?? '-' }}</p>
                                    @if (!empty($upd['photo_url']))
                                        <img src="{{ $api->mediaUrl($upd['photo_url']) }}" alt="Foto progres lapangan" class="mt-2 max-h-48 w-full rounded-xl object-cover" loading="lazy">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-card>
            </div>
        </div>
    </div>
</x-layout>
