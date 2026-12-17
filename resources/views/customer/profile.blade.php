<x-layout title="Profil Pelanggan — Siram Tumbuh">
    @php
        $avatarUrl = $api->mediaUrl($user['avatar'] ?? null);
        $initials  = strtoupper(mb_substr(trim((string) ($user['name'] ?? 'P')), 0, 2));
    @endphp

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Profil & Keamanan'],
        ]" />

        <div class="border-b border-[#E2E5DC] pb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#3E6250]">Pengaturan Akun</p>
            <h1 class="mt-1 font-heading text-3xl font-semibold text-[#26332C]">Pengaturan Profil Pelanggan</h1>
            <p class="mt-1.5 text-sm text-[#5A6860]">Kelola data kontak, foto profil, dan keamanan kata sandi Anda. Perubahan langsung tersinkronisasi dengan sistem Mitra Rizki.</p>
        </div>

        @if ($errors->any())
            <x-alert variant="error">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Kartu Foto Profil --}}
            <x-card class="lg:col-span-4 h-fit">
                <h2 class="font-heading text-lg font-semibold text-[#26332C]">Foto Profil</h2>
                <div class="mt-5 flex flex-col items-center text-center">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Foto Profil {{ $user['name'] ?? '' }}" class="h-28 w-28 rounded-2xl border border-[#E2E5DC] object-cover shadow-xs">
                    @else
                        <div class="flex h-28 w-28 items-center justify-center rounded-2xl bg-[#244B3A] font-heading text-3xl font-semibold text-[#F7F8F4]">
                            {{ $initials }}
                        </div>
                    @endif
                    <p class="mt-4 font-heading text-lg font-semibold text-[#26332C]">{{ $user['name'] ?? '' }}</p>
                    <p class="text-xs text-[#5A6860]">{{ $user['email'] ?? '' }}</p>
                    <x-badge variant="forest" class="mt-2.5">Akun Pelanggan Aktif</x-badge>
                </div>

                <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="mt-6 space-y-3 border-t border-[#E2E5DC] pt-5">
                    @csrf
                    <label for="avatar" class="block text-xs font-semibold text-[#26332C]">Unggah Foto Baru (JPG/PNG/WebP, maks 3 MB)</label>
                    <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required class="block w-full text-xs text-[#5A6860] file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#ECF2EE] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#244B3A]">
                    <x-button type="submit" variant="outline" size="sm" class="w-full">Simpan Foto Profil</x-button>
                </form>
            </x-card>

            {{-- Form Informasi Akun & Ganti Password --}}
            <div class="lg:col-span-8 space-y-6">
                <x-card>
                    <h2 class="font-heading text-lg font-semibold text-[#26332C]">Informasi Akun</h2>
                    <p class="mt-1 text-xs text-[#5A6860]">Data ini digunakan secara otomatis saat Anda melakukan booking survei dan pembuatan invoice resmi.</p>

                    <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="field-label">Nama Lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user['name'] ?? '') }}" required class="field-input">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="email" class="field-label">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $user['email'] ?? '') }}" required class="field-input">
                            </div>
                            <div>
                                <label for="phone" class="field-label">Nomor Telepon / WhatsApp</label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone', $user['phone'] ?? '') }}" required class="field-input">
                            </div>
                        </div>

                        <div>
                            <label for="address" class="field-label">Alamat Utama</label>
                            <textarea id="address" name="address" rows="2" class="field-input">{{ old('address', $user['address'] ?? '') }}</textarea>
                        </div>

                        <label class="flex items-start gap-2.5 rounded-xl border border-[#F0D6AE] bg-[#FDF5E8] p-3.5 text-xs text-[#7C4710]">
                            <input type="checkbox" name="confirm_email_change" value="1" class="mt-0.5 rounded border-[#D9C5A1] text-[#244B3A]">
                            <span>Saya mengonfirmasi perubahan email (centang hanya jika Anda mengubah alamat email login; seluruh proyek Anda otomatis disinkronkan ke email baru).</span>
                        </label>

                        <div class="flex justify-end pt-1">
                            <x-button type="submit" variant="primary">Simpan Perubahan Profil</x-button>
                        </div>
                    </form>
                </x-card>

                <x-card>
                    <h2 class="font-heading text-lg font-semibold text-[#26332C]">Keamanan &amp; Ganti Password</h2>
                    <p class="mt-1 text-xs text-[#5A6860]">Gunakan kata sandi yang kuat untuk menjaga keamanan akun dan akses proyek Anda.</p>

                    <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="field-label">Password Saat Ini</label>
                            <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="field-input">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="new_password" class="field-label">Password Baru (min. 6 karakter)</label>
                                <input id="new_password" type="password" name="new_password" required autocomplete="new-password" class="field-input">
                            </div>
                            <div>
                                <label for="new_password_confirmation" class="field-label">Konfirmasi Password Baru</label>
                                <input id="new_password_confirmation" type="password" name="new_password_confirmation" required autocomplete="new-password" class="field-input">
                            </div>
                        </div>

                        <label class="flex items-start gap-2.5 rounded-xl border border-[#D3E0D7] bg-[#ECF2EE]/70 p-3.5 text-xs text-[#244B3A]">
                            <input type="checkbox" name="confirm_password_change" value="1" required class="mt-0.5 rounded border-[#8FAE91] text-[#244B3A]">
                            <span>Saya yakin ingin mengganti password akun Siram Tumbuh saya.</span>
                        </label>

                        <div class="flex justify-end pt-1">
                            <x-button type="submit" variant="cta">Perbarui Password</x-button>
                        </div>
                    </form>
                </x-card>
            </div>
        </div>
    </div>
</x-layout>
