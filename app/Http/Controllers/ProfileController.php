<?php

namespace App\Http\Controllers;

use App\Services\SiramApiClient;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(private SiramApiClient $api) {}

    public function show()
    {
        $res = $this->api->get('auth/profile');
        $user = ($res['ok'] && !empty($res['data']['user']))
            ? $res['data']['user']
            : session('customer_user');

        if ($res['ok'] && !empty($res['data']['user'])) {
            session(['customer_user' => $res['data']['user']]);
        }

        return view('customer.profile', [
            'user' => $user,
            'api'  => $this->api,
        ]);
    }

    public function update(Request $request)
    {
        $currentUser = session('customer_user', []);
        $currentEmail = strtolower(trim((string) ($currentUser['email'] ?? '')));

        $validated = $request->validate([
            'name'    => ['required', 'string', 'min:2', 'max:100'],
            'email'   => ['required', 'email', 'max:120'],
            'phone'   => ['required', 'string', 'min:9', 'max:20'],
            'address' => ['nullable', 'string', 'max:300'],
        ], [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
        ]);

        $newEmail = strtolower(trim($validated['email']));
        if ($newEmail !== $currentEmail && !$request->boolean('confirm_email_change')) {
            return back()
                ->withInput()
                ->withErrors(['confirm_email_change' => 'Centang konfirmasi perubahan email karena perubahan ini memengaruhi alamat login & riwayat proyek Anda.']);
        }

        $res = $this->api->put('auth/profile', [
            'name'    => trim($validated['name']),
            'email'   => $newEmail,
            'phone'   => trim($validated['phone']),
            'address' => trim((string) ($validated['address'] ?? '')),
        ]);

        if (!$res['ok'] || empty($res['data']['user'])) {
            return back()
                ->withInput()
                ->with('error', $res['message'] ?: 'Gagal memperbarui profil.');
        }

        session(['customer_user' => $res['data']['user']]);

        return redirect()->route('profile.show')
            ->with('success', 'Profil berhasil diperbarui dan tersimpan ke sistem utama.');
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'avatar.required' => 'Pilih foto profil terlebih dahulu.',
            'avatar.image'    => 'File harus berupa gambar JPG, PNG, atau WebP.',
            'avatar.max'      => 'Ukuran foto profil maksimal 3 MB.',
        ]);

        $res = $this->api->upload('auth/avatar', 'avatar', $request->file('avatar'));

        if (!$res['ok'] || empty($res['data']['user'])) {
            return back()->with('error', $res['message'] ?: 'Gagal mengunggah foto profil.');
        }

        session(['customer_user' => $res['data']['user']]);

        return redirect()->route('profile.show')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password'          => ['required', 'string'],
            'new_password'              => ['required', 'string', 'min:6', 'confirmed'],
            'confirm_password_change'   => ['accepted'],
        ], [
            'current_password.required'        => 'Password saat ini wajib diisi.',
            'new_password.min'                 => 'Password baru minimal 6 karakter.',
            'new_password.confirmed'           => 'Konfirmasi password baru tidak cocok.',
            'confirm_password_change.accepted' => 'Centang konfirmasi perubahan password terlebih dahulu.',
        ]);

        $res = $this->api->put('auth/password', [
            'current_password' => $validated['current_password'],
            'new_password'     => $validated['new_password'],
        ]);

        if (!$res['ok']) {
            return back()->withErrors(['current_password' => $res['message'] ?: 'Gagal mengganti password.']);
        }

        return redirect()->route('profile.show')
            ->with('success', 'Password berhasil diubah.');
    }
}
