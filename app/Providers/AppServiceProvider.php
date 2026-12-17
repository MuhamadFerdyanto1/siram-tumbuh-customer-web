<?php

namespace App\Providers;

use App\Services\SiramApiClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        if ($this->app->environment('production') || request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }

        View::composer('components.layout', function ($view) {
            $unreadCount = 0;
            $user = session('customer_user');

            if ($user && session()->has('customer_token') && !empty($user['id'])) {
                $cacheKey = 'customer_unread_notif_' . $user['id'];
                $unreadCount = (int) Cache::remember($cacheKey, 20, function () {
                    $res = app(SiramApiClient::class)->get('notifications', ['unread' => 1]);
                    return ($res['ok'] && isset($res['data']['unread_count']))
                        ? (int) $res['data']['unread_count']
                        : 0;
                });
            }

            $view->with('unreadNotifCount', $unreadCount);
        });
    }
}
