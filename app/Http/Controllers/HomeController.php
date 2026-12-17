<?php

namespace App\Http\Controllers;

use App\Services\SiramApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __construct(private SiramApiClient $api) {}

    public function index()
    {
        $promos       = $this->cachedPublicGet('siram_pub_promos', 'promos', 120);
        $themes       = $this->cachedPublicGet('siram_pub_themes', 'spk/themes', 120);
        $packages     = $this->cachedPublicGet('siram_pub_packages', 'packages', 120);
        $testimonials = $this->cachedPublicGet('siram_pub_testimonials', 'testimonials', 180);

        $apiOffline = !$themes['ok'] && !$packages['ok'] && $themes['status'] === 503;

        return view('home', [
            'promos'          => is_array($promos['data']) ? array_slice($promos['data'], 0, 3) : [],
            'themes'          => is_array($themes['data']) ? $themes['data'] : [],
            'packages'        => is_array($packages['data']) ? array_slice($packages['data'], 0, 6) : [],
            'testimonials'    => is_array($testimonials['data']) ? array_slice($testimonials['data'], 0, 4) : [],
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
