<x-layout title="Chat Konsultasi — Siram Tumbuh">
    <div class="mx-auto max-w-5xl space-y-5 px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Chat Konsultasi'],
        ]" />

        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E2E5DC] pb-5">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="font-heading text-3xl font-semibold text-[#26332C]">Konsultasi Admin Mitra Rizki</h1>
                    <span id="chat-live-indicator" class="inline-flex items-center gap-1.5 rounded-full border border-[#D3E0D7] bg-[#ECF2EE] px-2.5 py-0.5 text-[11px] font-semibold text-[#244B3A]">
                        <span class="h-2 w-2 rounded-full bg-[#244B3A]" aria-hidden="true"></span> Terhubung
                    </span>
                </div>
                <p class="mt-1.5 text-sm text-[#5A6860]">Diskusikan konsep taman tropis, jadwal survei, revisi desain, atau penyesuaian RAB langsung dengan admin.</p>
            </div>

            @if (!empty($projects))
                <form method="GET" action="{{ route('chat.index') }}" class="flex items-center gap-2">
                    <label for="chat-proj" class="text-xs font-semibold text-[#26332C]">Topik Proyek:</label>
                    <select id="chat-proj" name="project_id" onchange="this.form.submit()" class="rounded-xl border border-[#D4D9CE] bg-white px-3 py-2 text-xs font-semibold text-[#26332C]">
                        <option value="">Konsultasi Umum</option>
                        @foreach ($projects as $p)
                            <option value="{{ $p['id'] }}" @selected((string) $projectId === (string) $p['id'])>Proyek #{{ $p['id'] }} — {{ $p['status'] ?? '' }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

        @if ($apiError)
            <x-alert variant="error">{{ $apiError }}</x-alert>
        @endif

        <x-card padding="p-0 overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#E2E5DC] bg-[#F7F8F4] px-5 py-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#244B3A] font-heading text-xs font-semibold text-white">MR</span>
                    <div>
                        <p class="text-sm font-semibold text-[#26332C]">Tim Konsultan Mitra Rizki</p>
                        <p class="text-xs text-[#5A6860]">{{ $projectId ? 'Percakapan khusus Proyek #' . $projectId : 'Konsultasi umum layanan taman Pontianak' }}</p>
                    </div>
                </div>
                @if ($projectId)
                    <a href="{{ route('projects.show', $projectId) }}" class="text-xs font-semibold text-[#244B3A] hover:underline">Buka Detail Proyek</a>
                @endif
            </div>

            <div id="chat-messages" class="h-[440px] space-y-3.5 overflow-y-auto bg-[#F7F8F4]/70 p-5" aria-live="polite">
                @forelse ($messages as $m)
                    @php
                        $isCustomer = ($m['sender_role'] ?? '') === 'customer';
                        $isRead     = !empty($m['is_read']);
                        $rawMsg     = (string) ($m['message'] ?? '');
                        preg_match_all('/https?:\/\/[^\s<>"\']+/', $rawMsg, $urlMatches);
                        $mediaLinks = array_slice(array_unique($urlMatches[0] ?? []), 0, 2);
                    @endphp
                    <div class="flex {{ $isCustomer ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[82%] rounded-2xl px-4 py-3 text-sm shadow-xs {{ $isCustomer ? 'bg-[#244B3A] text-white rounded-br-sm' : 'border border-[#E2E5DC] bg-white text-[#26332C] rounded-bl-sm' }}">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-[11px] font-semibold {{ $isCustomer ? 'text-[#D9C5A1]' : 'text-[#3E6250]' }}">
                                    {{ $isCustomer ? ($user['name'] ?? 'Anda') : 'Admin Mitra Rizki' }}
                                </p>
                                @if (!$isCustomer && !$isRead)
                                    <span class="rounded-full bg-[#FDF3E7] px-2 py-0.5 text-[10px] font-semibold text-[#9A4408]">Baru</span>
                                @endif
                            </div>
                            <p class="mt-1 whitespace-pre-line break-words">{{ $rawMsg }}</p>

                            @foreach ($mediaLinks as $link)
                                @php $lowerLink = strtolower(parse_url($link, PHP_URL_PATH) ?: ''); @endphp
                                @if (preg_match('/\.(jpg|jpeg|png|webp|gif)$/', $lowerLink))
                                    <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="mt-2 block overflow-hidden rounded-xl border {{ $isCustomer ? 'border-white/20' : 'border-[#E2E5DC]' }}">
                                        <img src="{{ $link }}" alt="Lampiran gambar konsultasi" loading="lazy" class="max-h-48 w-full object-cover">
                                    </a>
                                @elseif (str_ends_with($lowerLink, '.pdf'))
                                    <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-2 rounded-lg border px-2.5 py-1.5 text-xs font-semibold {{ $isCustomer ? 'border-white/25 bg-white/10 text-white hover:bg-white/20' : 'border-[#E2E5DC] bg-[#F7F8F4] text-[#244B3A] hover:bg-[#ECF2EE]' }}">
                                        Lihat Dokumen PDF
                                    </a>
                                @endif
                            @endforeach

                            <p class="mt-1.5 text-right text-[10px] {{ $isCustomer ? 'text-white/75' : 'text-[#5A6860]' }}">
                                {{ $m['created_at'] ?? '' }}
                                @if ($isCustomer)
                                    &middot; {{ $isRead ? 'Dibaca' : 'Terkirim' }}
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div id="chat-empty-state" class="flex h-full flex-col items-center justify-center text-center">
                        <p class="font-heading text-base font-semibold text-[#26332C]">Mulai Percakapan</p>
                        <p class="mt-1 max-w-sm text-sm text-[#5A6860]">Belum ada percakapan. Kirim pesan pertama Anda kepada admin Mitra Rizki untuk konsultasi taman.</p>
                    </div>
                @endforelse
            </div>

            <div id="chat-error-box" class="hidden border-t border-[#FECACA] bg-[#FEF2F2] px-5 py-2.5 text-xs font-semibold text-[#B91C1C]" role="alert"></div>

            <form id="chat-form" method="POST" action="{{ route('chat.send') }}" class="flex flex-wrap gap-2.5 border-t border-[#E2E5DC] bg-white p-4 sm:flex-nowrap">
                @csrf
                @if ($projectId)
                    <input type="hidden" name="project_id" value="{{ $projectId }}">
                @endif
                <label for="chat-input" class="sr-only">Tulis pesan</label>
                <input id="chat-input" type="text" name="message" value="{{ old('message') }}" maxlength="1000" required placeholder="Tulis pertanyaan atau tautan referensi desain Anda..." class="field-input mt-0 flex-1">
                <x-button id="chat-submit-btn" type="submit" variant="cta" class="shrink-0">Kirim Pesan</x-button>
            </form>
        </x-card>
    </div>

    {{-- shortcut: visibility-aware 6s AJAX polling, upgrade to Laravel Reverb/WebSocket when dedicated WebSocket server is provisioned --}}
    <script>
        (function () {
            const box = document.getElementById('chat-messages');
            const form = document.getElementById('chat-form');
            const input = document.getElementById('chat-input');
            const submitBtn = document.getElementById('chat-submit-btn');
            const errBox = document.getElementById('chat-error-box');
            const pollUrl = @json(route('chat.poll', array_filter(['project_id' => $projectId])));
            const sendUrl = @json(route('chat.send'));
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const myName = @json($user['name'] ?? 'Anda');
            const projectId = @json($projectId);

            if (box) box.scrollTop = box.scrollHeight;

            function escapeHtml(str) {
                return String(str ?? '').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
            }

            function renderAttachments(rawText, isCust) {
                const urls = String(rawText ?? '').match(/https?:\/\/[^\s<>"']+/g) || [];
                return [...new Set(urls)].slice(0, 2).map(u => {
                    const cleanPath = u.split('?')[0].toLowerCase();
                    const safeUrl = escapeHtml(u);
                    if (/\.(jpg|jpeg|png|webp|gif)$/.test(cleanPath)) {
                        return `<a href="${safeUrl}" target="_blank" rel="noopener noreferrer" class="mt-2 block overflow-hidden rounded-xl border ${isCust ? 'border-white/20' : 'border-[#E2E5DC]'}"><img src="${safeUrl}" alt="Lampiran gambar konsultasi" loading="lazy" class="max-h-48 w-full object-cover"></a>`;
                    }
                    if (cleanPath.endsWith('.pdf')) {
                        return `<a href="${safeUrl}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-2 rounded-lg border px-2.5 py-1.5 text-xs font-semibold ${isCust ? 'border-white/25 bg-white/10 text-white' : 'border-[#E2E5DC] bg-[#F7F8F4] text-[#244B3A]'}">Lihat Dokumen PDF</a>`;
                    }
                    return '';
                }).join('');
            }

            function renderMessages(messages) {
                if (!box || !Array.isArray(messages) || messages.length === 0) return;
                const nearBottom = (box.scrollHeight - box.scrollTop - box.clientHeight) < 80;
                box.innerHTML = messages.map(m => {
                    const isCust = m.sender_role === 'customer';
                    const isRead = Number(m.is_read) === 1;
                    const statusTxt = isCust ? ` &middot; ${isRead ? 'Dibaca' : 'Terkirim'}` : '';
                    return `<div class="flex ${isCust ? 'justify-end' : 'justify-start'}">
                        <div class="max-w-[82%] rounded-2xl px-4 py-3 text-sm shadow-xs ${isCust ? 'bg-[#244B3A] text-white rounded-br-sm' : 'border border-[#E2E5DC] bg-white text-[#26332C] rounded-bl-sm'}">
                            <p class="text-[11px] font-semibold ${isCust ? 'text-[#D9C5A1]' : 'text-[#3E6250]'}">${escapeHtml(isCust ? myName : 'Admin Mitra Rizki')}</p>
                            <p class="mt-1 whitespace-pre-line break-words">${escapeHtml(m.message)}</p>
                            ${renderAttachments(m.message, isCust)}
                            <p class="mt-1.5 text-right text-[10px] ${isCust ? 'text-white/75' : 'text-[#5A6860]'}">${escapeHtml(m.created_at || '')}${statusTxt}</p>
                        </div>
                    </div>`;
                }).join('');
                if (nearBottom) box.scrollTop = box.scrollHeight;
            }

            async function pollMessages() {
                if (document.hidden) return;
                try {
                    const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data.ok) renderMessages(data.messages);
                } catch (_) {}
            }

            setInterval(pollMessages, 6000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) pollMessages();
            });

            form?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const text = (input?.value || '').trim();
                if (!text) return;

                errBox?.classList.add('hidden');
                if (submitBtn) submitBtn.disabled = true;

                try {
                    const res = await fetch(sendUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ message: text, project_id: projectId || null })
                    });
                    const data = await res.json();
                    if (res.ok && data.ok) {
                        input.value = '';
                        await pollMessages();
                        if (box) box.scrollTop = box.scrollHeight;
                    } else if (errBox) {
                        errBox.textContent = data.message || 'Gagal mengirim pesan.';
                        errBox.classList.remove('hidden');
                    }
                } catch (_) {
                    if (errBox) {
                        errBox.textContent = 'Koneksi terputus saat mengirim pesan.';
                        errBox.classList.remove('hidden');
                    }
                } finally {
                    if (submitBtn) submitBtn.disabled = false;
                }
            });
        })();
    </script>
</x-layout>
