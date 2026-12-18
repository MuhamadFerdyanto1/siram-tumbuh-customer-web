<x-layout title="Daftar Akun Pelanggan — Siram Tumbuh">
    <div class="mx-auto max-w-lg px-4 py-12 sm:px-6">
        <div class="mb-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#3E6250]">Mulai Proyek Taman Anda</p>
            <h1 class="mt-2 font-heading text-3xl font-semibold text-[#26332C]">Buat Akun Siram Tumbuh</h1>
            <p class="mt-2 text-sm text-[#5A6860]">Daftar gratis untuk memesan survei lahan, menyimpan tema favorit, dan melacak proyek secara transparan.</p>
        </div>

        <x-card padding="p-6 sm:p-8">
            @if ($errors->any())
                <x-alert variant="error" class="mb-5">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="field-label">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="field-input">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="email" class="field-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="field-input">
                    </div>
                    <div>
                        <label for="phone" class="field-label">No. WhatsApp / HP</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="08xxxxxxxxxx" class="field-input">
                    </div>
                </div>

                <div>
                    <label for="address" class="field-label">Alamat (Pontianak / Sekitarnya)</label>
                    <textarea id="address" name="address" rows="2" class="field-input">{{ old('address') }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="field-label">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="field-input">
                    </div>
                    <div>
                        <label for="password_confirmation" class="field-label">Ulangi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="field-input">
                    </div>
                </div>

                <div class="pt-2">
                    <x-button type="submit" variant="cta" size="lg" class="w-full">Daftar Akun</x-button>
                </div>
            </form>

            @include('auth._google_button', ['buttonText' => 'signup_with'])

            <p class="mt-6 border-t border-[#E2E5DC] pt-5 text-center text-sm text-[#5A6860]">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#244B3A] hover:underline">Masuk di sini</a>
            </p>
        </x-card>
    </div>
</x-layout>
