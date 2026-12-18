<?php

namespace App\Http\Controllers;

use App\Services\SiramApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    // shortcut: static portfolio links override GET /api/testimonials; switch back to API once backend testimonials store these URLs
    private const PORTFOLIO_LINKS = [
        [
            'title'         => 'Dokumentasi Taman Tropis Mitra Rizki #1',
            'ig_url'        => 'https://www.instagram.com/reel/Dgo8PaaSwik/?gwpx=bmgxMnZ3Yng4MHF4',
            'embed_url'     => 'https://www.instagram.com/reel/Dgo8PaaSwik/embed/',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=600&auto=format&fit=crop',
        ],
        [
            'title'         => 'Dokumentasi Taman Tropis Mitra Rizki #2',
            'ig_url'        => 'https://www.instagram.com/reel/Dg7iCJFSaiZ/?knvt=MW9qNzYxbmxudTh0bQ==',
            'embed_url'     => 'https://www.instagram.com/reel/Dg7iCJFSaiZ/embed/',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?q=80&w=600&auto=format&fit=crop',
        ],
        [
            'title'         => 'Hasil Pengerjaan Lanskap Mitra Rizki #1',
            'ig_url'        => 'https://vt.tiktok.com/ZSGxSnvQ4/',
            'embed_url'     => 'https://www.tiktok.com/player/v1/7718373259745479942?music_info=1&description=1',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1592150621744-aca64f48394a?q=80&w=600&auto=format&fit=crop',
        ],
        [
            'title'         => 'Hasil Pengerjaan Lanskap Mitra Rizki #2',
            'ig_url'        => 'https://vt.tiktok.com/ZSGxAXjQC/',
            'embed_url'     => 'https://www.tiktok.com/player/v1/7719507271113346325?music_info=1&description=1',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1558904541-efa843a96f01?q=80&w=600&auto=format&fit=crop',
        ],
        [
            'title'         => 'Hasil Pengerjaan Lanskap Mitra Rizki #3',
            'ig_url'        => 'https://vt.tiktok.com/ZSGxAV1EA/',
            'embed_url'     => 'https://www.tiktok.com/player/v1/7719407178183904532?music_info=1&description=1',
            'thumbnail_url' => 'https://images.unsplash.com/photo-1598902108854-10e335adac99?q=80&w=600&auto=format&fit=crop',
        ],
    ];

    public function __construct(private SiramApiClient $api) {}

    public function index()
    {
        $promos   = $this->cachedPublicGet('siram_pub_promos', 'promos', 120);
        $themes   = $this->cachedPublicGet('siram_pub_themes', 'spk/themes', 120);
        $packages = $this->cachedPublicGet('siram_pub_packages', 'packages', 120);

        $apiOffline = !$themes['ok'] && !$packages['ok'] && $themes['status'] === 503;

        return view('home', [
            'promos'          => is_array($promos['data']) ? array_slice($promos['data'], 0, 3) : [],
            'themes'          => is_array($themes['data']) ? $themes['data'] : [],
            'packages'        => is_array($packages['data']) ? array_slice($packages['data'], 0, 6) : [],
            'testimonials'    => self::PORTFOLIO_LINKS,
            'savedThemeCodes' => $this->savedThemeCodes(),
            'apiOffline'      => $apiOffline,
            'api'             => $this->api,
        ]);
    }

    public function services(Request $request)
    {
        $category = trim((string) $request->query('category', ''));
        $search   = trim((string) $request->query('search', ''));
        $sort     = trim((string) $request->query('sort', 'default'));

        $packageQuery = array_filter([
            'category' => $category,
            'search'   => $search,
        ]);

        $packages = $this->api->get('packages', $packageQuery);
        $allPkgs  = empty($packageQuery) ? $packages : $this->cachedPublicGet('siram_pub_packages', 'packages', 120);
        $themes   = $this->cachedPublicGet('siram_pub_themes', 'spk/themes', 120);
        $catalogs = $this->api->get('catalogs');

        $packageList = is_array($packages['data']) ? $packages['data'] : [];
        if ($sort === 'price_asc') {
            usort($packageList, fn($a, $b) => ((float) ($a['price'] ?? 0)) <=> ((float) ($b['price'] ?? 0)));
        } elseif ($sort === 'price_desc') {
            usort($packageList, fn($a, $b) => ((float) ($b['price'] ?? 0)) <=> ((float) ($a['price'] ?? 0)));
        } elseif ($sort === 'name_asc') {
            usort($packageList, fn($a, $b) => strcasecmp((string) ($a['name'] ?? ''), (string) ($b['name'] ?? '')));
        }

        $allPkgList = is_array($allPkgs['data'] ?? null) ? $allPkgs['data'] : $packageList;
        $categories = array_values(array_unique(array_filter(array_column($allPkgList, 'category'))));

        return view('services.index', [
            'packages'        => $packageList,
            'themes'          => is_array($themes['data']) ? $themes['data'] : [],
            'catalogs'        => is_array($catalogs['data']) ? $catalogs['data'] : [],
            'categories'      => $categories,
            'category'        => $category,
            'search'          => $search,
            'sort'            => $sort,
            'savedThemeCodes' => $this->savedThemeCodes(),
            'apiOffline'      => !$themes['ok'] && !$packages['ok'] && $themes['status'] === 503,
            'api'             => $this->api,
        ]);
    }

    public function themeDetail(string $code)
    {
        $res = $this->api->get('spk/themes/' . urlencode($code));
        if (!$res['ok'] || !is_array($res['data'])) {
            abort(404, 'Tema taman tropis tidak ditemukan.');
        }

        $savedCodes = $this->savedThemeCodes();

        return view('services.theme', [
            'theme'   => $res['data'],
            'isSaved' => in_array(strtoupper((string) ($res['data']['theme_code'] ?? '')), $savedCodes, true),
            'api'     => $this->api,
        ]);
    }

    public function compareThemes(Request $request)
    {
        $res    = $this->api->get('spk/themes');
        $themes = is_array($res['data']) ? $res['data'] : [];

        $rawCodes = $request->query('codes', []);
        if (is_string($rawCodes)) {
            $rawCodes = array_filter(array_map('trim', explode(',', $rawCodes)));
        }
        $codes = array_values(array_unique(array_map(fn($c) => strtoupper((string) $c), is_array($rawCodes) ? $rawCodes : [])));

        $notice = null;
        if (count($codes) > 3) {
            $codes  = array_slice($codes, 0, 3);
            $notice = 'Perbandingan dibatasi maksimal 3 tema sekaligus. Menampilkan 3 tema pertama yang dipilih.';
        }

        if (empty($codes) && !empty($themes)) {
            $codes = array_map(fn($t) => strtoupper((string) $t['theme_code']), array_slice($themes, 0, 3));
        }

        $themesByCode = [];
        foreach ($themes as $t) {
            $themesByCode[strtoupper((string) $t['theme_code'])] = $t;
        }

        $selectedThemes = [];
        foreach ($codes as $code) {
            if (isset($themesByCode[$code])) {
                $selectedThemes[] = $themesByCode[$code];
            }
        }

        return view('services.compare', [
            'themes'         => $themes,
            'selectedThemes' => $selectedThemes,
            'selectedCodes'  => array_map(fn($t) => strtoupper((string) $t['theme_code']), $selectedThemes),
            'notice'         => $notice,
            'apiOffline'     => !$res['ok'] && $res['status'] === 503,
            'api'            => $this->api,
        ]);
    }

    private function cachedPublicGet(string $cacheKey, string $endpoint, int $ttlSeconds): array
    {
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ($cached['ok'] ?? false)) {
            return $cached;
        }
        $res = $this->api->get($endpoint);
        if ($res['ok']) {
            Cache::put($cacheKey, $res, $ttlSeconds);
        }
        return $res;
    }

    private function savedThemeCodes(): array
    {
        if (!session()->has('customer_token')) {
            return [];
        }
        $res = $this->api->get('wishlists');
        if (!$res['ok'] || !is_array($res['data'])) {
            return [];
        }
        return array_values(array_filter(array_map(
            fn($t) => strtoupper((string) ($t['theme_code'] ?? '')),
            $res['data']
        )));
    }
}
