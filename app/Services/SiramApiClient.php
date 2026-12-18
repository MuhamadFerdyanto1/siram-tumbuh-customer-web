<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Throwable;

class SiramApiClient
{
    private string $baseUrl;
    private string $backendUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('siram.api_url');
        $this->backendUrl = config('siram.backend_url');
        $this->timeout = (int) config('siram.timeout', 10);
    }

    public function get(string $path, array $query = []): array
    {
        try {
            $response = $this->http()->get($this->url($path), $query);
            return $this->normalize($response);
        } catch (Throwable $e) {
            return $this->connectionError($e);
        }
    }

    public function post(string $path, array $payload = []): array
    {
        try {
            $response = $this->http()->post($this->url($path), $payload);
            return $this->normalize($response);
        } catch (Throwable $e) {
            return $this->connectionError($e);
        }
    }

    public function put(string $path, array $payload = []): array
    {
        try {
            $response = $this->http()->put($this->url($path), $payload);
            return $this->normalize($response);
        } catch (Throwable $e) {
            return $this->connectionError($e);
        }
    }

    public function delete(string $path): array
    {
        try {
            $response = $this->http()->delete($this->url($path));
            return $this->normalize($response);
        } catch (Throwable $e) {
            return $this->connectionError($e);
        }
    }

    public function upload(string $path, string $field, UploadedFile $file, array $extra = []): array
    {
        try {
            $response = $this->http()
                ->attach($field, file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post($this->url($path), $extra);
            return $this->normalize($response);
        } catch (Throwable $e) {
            return $this->connectionError($e);
        }
    }

    // shortcut: remap two dead Unsplash photo IDs stored in backend seed data until DB rows are updated
    private const BROKEN_EXTERNAL_MEDIA_MAP = [
        'photo-1558904541-efa843a96f0f'    => 'photo-1558904541-efa843a96f01',
        'photo-1507484467459-0c84bc222237' => 'photo-1598902108854-10e335adac99',
    ];

    public function mediaUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }
        $path = str_replace(
            array_keys(self::BROKEN_EXTERNAL_MEDIA_MAP),
            array_values(self::BROKEN_EXTERNAL_MEDIA_MAP),
            $path
        );
        $backendPrefix = rtrim($this->backendUrl, '/') . '/';
        if (str_starts_with($path, $backendPrefix)) {
            $path = substr($path, strlen($backendPrefix));
        } elseif (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return url('/backend-media/' . ltrim($path, '/'));
    }

    /**
     * Curated tropical landscape imagery per theme code (T01-T07) until admin theme photos are uploaded.
     * shortcut: static Unsplash tropical garden URLs, upgrade when spk_themes adds a photo_url column.
     */
    public function themePhoto(?string $code): string
    {
        $map = [
            'T01' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=1000&auto=format&fit=crop',
            'T02' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?q=80&w=1000&auto=format&fit=crop',
            'T03' => 'https://images.unsplash.com/photo-1592150621744-aca64f48394a?q=80&w=1000&auto=format&fit=crop',
            'T04' => 'https://images.unsplash.com/photo-1519331379826-f10be5486c6f?q=80&w=1000&auto=format&fit=crop',
            'T05' => 'https://images.unsplash.com/photo-1598902108854-10e335adac99?q=80&w=1000&auto=format&fit=crop',
            'T06' => 'https://images.unsplash.com/photo-1558904541-efa843a96f01?q=80&w=1000&auto=format&fit=crop',
            'T07' => 'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?q=80&w=1000&auto=format&fit=crop',
        ];
        return $map[strtoupper(trim((string) $code))] ?? $map['T01'];
    }

    private function http()
    {
        $req = Http::connectTimeout(min(10, max(3, $this->timeout)))
            ->timeout($this->timeout)
            ->acceptJson()
            ->withHeaders(['X-API-KEY' => (string) config('siram.api_key')]);

        $token = session('customer_token');
        if (is_string($token) && $token !== '') {
            $req = $req->withToken($token);
        }
        return $req;
    }

    private function url(string $path): string
    {
        return $this->baseUrl . '/' . ltrim($path, '/');
    }

    private function normalize($response): array
    {
        $json = $response->json();
        $isArray = is_array($json);

        // Chat controller returns raw list/object without standard {success, data} envelope
        $data = $isArray && array_key_exists('data', $json) ? $json['data'] : ($isArray ? $json : null);
        $message = $isArray ? ($json['message'] ?? $json['messages']['error'] ?? '') : '';

        return [
            'ok'      => $response->successful(),
            'status'  => $response->status(),
            'message' => is_string($message) ? $message : '',
            'data'    => $data,
            'raw'     => $json,
        ];
    }

    private function connectionError(Throwable $e): array
    {
        return [
            'ok'      => false,
            'status'  => 503,
            'message' => 'Tidak dapat terhubung ke server Siram Tumbuh. Pastikan backend CI4 aktif.',
            'data'    => null,
            'raw'     => null,
        ];
    }
}
