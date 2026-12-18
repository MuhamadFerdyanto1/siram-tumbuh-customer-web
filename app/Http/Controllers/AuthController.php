<?php

namespace App\Http\Controllers;

use App\Services\SiramApiClient;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private SiramApiClient $api) {}

    public function showLogin()
    {
        if (session()->has('customer_user')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string', 'min:4'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $res = $this->api->post('auth/login', [
            'email'    => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
        ]);

        if (!$res['ok'] || empty($res['data']['user']) || empty($res['data']['token'])) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $res['message'] ?: 'Email atau password salah.']);
        }

        $request->session()->regenerate();
        session([
            'customer_user'  => $res['data']['user'],
            'customer_token' => $res['data']['token'],
        ]);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang kembali, ' . ($res['data']['user']['name'] ?? 'Pelanggan') . '!');
    }

    public function loginWithGoogle(Request $request)
    {
        if (trim((string) config('siram.google_client_id', '')) === '') {
            return redirect()->route('login')
                ->withErrors(['email' => 'Login Google belum dikonfigurasi pada server.']);
        }

        $validated = $request->validate([
            'credential' => ['required', 'string', 'max:4096'],
        ], [
            'credential.required' => 'Token autentikasi Google tidak ditemukan.',
        ]);

        $res = $this->api->post('auth/google', [
            'id_token' => trim($validated['credential']),
        ]);

        if (!$res['ok'] || empty($res['data']['user']) || empty($res['data']['token'])) {
            return redirect()->route('login')
                ->withErrors(['email' => $res['message'] ?: 'Gagal masuk dengan akun Google. Silakan coba lagi.']);
        }

        $request->session()->regenerate();
        session([
            'customer_user'  => $res['data']['user'],
            'customer_token' => $res['data']['token'],
        ]);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, ' . ($res['data']['user']['name'] ?? 'Pelanggan') . '!');
    }

    public function showRegister()
    {
        if (session()->has('customer_user')) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'min:2', 'max:100'],
            'email'                 => ['required', 'email', 'max:120'],
            'phone'                 => ['required', 'string', 'min:9', 'max:20'],
            'address'               => ['nullable', 'string', 'max:255'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'phone.required'     => 'Nomor WhatsApp/HP wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $res = $this->api->post('auth/register', [
            'name'     => trim($validated['name']),
            'email'    => strtolower(trim($validated['email'])),
            'phone'    => trim($validated['phone']),
            'address'  => trim((string) ($validated['address'] ?? '')),
            'password' => $validated['password'],
        ]);

        if (!$res['ok'] || empty($res['data']['user']) || empty($res['data']['token'])) {
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['email' => $res['message'] ?: 'Gagal mendaftarkan akun.']);
        }

        $request->session()->regenerate();
        session([
            'customer_user'  => $res['data']['user'],
            'customer_token' => $res['data']['token'],
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Akun berhasil dibuat! Selamat datang di Siram Tumbuh.');
    }

    public function logout(Request $request)
    {
        $this->api->post('auth/logout');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }
}
