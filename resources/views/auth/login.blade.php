<x-layout title="Masuk Pelanggan — Siram Tumbuh">
    <div class="mx-auto max-w-md px-4 py-14 sm:px-6">
        <div class="mb-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#3E6250]">Portal Pelanggan Mitra Rizki</p>
            <h1 class="mt-2 font-heading text-3xl font-semibold text-[#26332C]">Masuk ke Akun Pelanggan</h1>
            <p class="mt-2 text-sm text-[#5A6860]">Pantau progres pembuatan taman, setujui desain 2D, dan konsultasi langsung dengan tim Pontianak.</p>
        </div>

        <x-card padding="p-6 sm:p-8">
            @if ($errors->any())
                <x-alert variant="error" class="mb-5">{{ $errors->first() }}</x-alert>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="field-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" class="field-input">
                </div>

                <div>
                    <label for="password" class="field-label">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="field-input">
                </div>

                <div class="pt-2">
                    <x-button type="submit" variant="primary" size="lg" class="w-full">Masuk</x-button>
                </div>
            </form>

            @include('auth._google_button', ['buttonText' => 'signin_with'])

            <p class="mt-6 border-t border-[#E2E5DC] pt-5 text-center text-sm text-[#5A6860]">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#B45309] hover:underline">Daftar sekarang</a>
            </p>
        </x-card>
    </div>
</x-layout>
