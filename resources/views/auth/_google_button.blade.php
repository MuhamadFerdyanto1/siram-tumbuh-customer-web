@php
    $googleClientId = trim((string) config('siram.google_client_id', ''));
    $buttonText = $buttonText ?? 'signin_with';
@endphp

<div class="my-5 flex items-center gap-3">
    <div class="h-px flex-1 bg-[#E2E5DC]"></div>
    <span class="text-xs font-medium uppercase tracking-wider text-[#7A8880]">atau</span>
    <div class="h-px flex-1 bg-[#E2E5DC]"></div>
</div>

@if ($googleClientId !== '')
    <form id="google-login-form" method="POST" action="{{ route('login.google') }}" class="hidden">
        @csrf
        <input type="hidden" name="credential" id="google-credential-input">
    </form>

    <div
        id="g_id_onload"
        data-client_id="{{ $googleClientId }}"
        data-context="{{ $buttonText === 'signup_with' ? 'signup' : 'signin' }}"
        data-ux_mode="popup"
        data-callback="handleGoogleCredential"
        data-auto_prompt="false"
    ></div>

    <div class="flex justify-center">
        <div
            class="g_id_signin"
            data-type="standard"
            data-shape="rectangular"
            data-theme="outline"
            data-text="{{ $buttonText }}"
            data-size="large"
            data-logo_alignment="left"
            data-width="320"
        ></div>
    </div>

    @once
        <script>
            window.handleGoogleCredential = function (response) {
                if (!response || !response.credential) {
                    return;
                }
                const input = document.getElementById('google-credential-input');
                const form = document.getElementById('google-login-form');
                if (input && form) {
                    input.value = response.credential;
                    form.submit();
                }
            };
        </script>
        <script src="https://accounts.google.com/gsi/client" async defer></script>
    @endonce
@else
    <div class="space-y-2 text-center">
        <button
            type="button"
            disabled
            aria-disabled="true"
            class="inline-flex w-full cursor-not-allowed items-center justify-center gap-2.5 rounded-xl border border-[#D8DDD2] bg-[#F7F8F4] px-4 py-2.5 text-sm font-semibold text-[#7A8880]"
        >
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.44a5.5 5.5 0 0 1-2.39 3.61v3h3.87c2.26-2.08 3.57-5.15 3.57-8.64Z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24Z"/>
                <path fill="#FBBC05" d="M5.28 14.29A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.29v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4-3.1Z"/>
                <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.28 6.61l4 3.1c.95-2.84 3.6-4.95 6.72-4.95Z"/>
            </svg>
            <span>{{ $buttonText === 'signup_with' ? 'Daftar dengan Google' : 'Masuk dengan Google' }}</span>
        </button>
        <p class="text-[11px] text-[#7A8880]">Login Google aktif otomatis setelah <code>GOOGLE_CLIENT_ID</code> diisi di konfigurasi server.</p>
    </div>
@endif
