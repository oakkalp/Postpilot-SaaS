<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Veritabanındaki settings tablosundan Google ve Apple OAuth bilgilerini
        // runtime'da config'e yükle. Böylece admin panelinden API key girmek yeterli olur.
        try {
            if (Schema::hasTable('settings')) {
                // Tüm sayfalara site adı ve logoyu ilet
                View::composer('*', function ($view) {
                    static $siteSettings = null;
                    if ($siteSettings === null) {
                        $siteSettings = \App\Models\Setting::whereIn('key', [
                            'google_login_enabled', 'apple_login_enabled',
                            'free_monthly_post_limit', 'site_name', 'site_logo',
                        ])->pluck('value', 'key');
                    }
                    $view->with([
                        'googleEnabled' => ($siteSettings['google_login_enabled'] ?? '1') === '1',
                        'appleEnabled'  => ($siteSettings['apple_login_enabled'] ?? '0') === '1',
                        'siteName'      => $siteSettings['site_name'] ?? config('app.name', 'PostPilot'),
                        'siteLogo'      => $siteSettings['site_logo'] ?? null,
                    ]);
                });

                $settings = \App\Models\Setting::whereIn('key', [
                    'google_client_id',
                    'google_client_secret',
                    'google_redirect',
                    'apple_client_id',
                    'apple_team_id',
                    'apple_key_id',
                    'apple_private_key',
                ])->pluck('value', 'key')->toArray();

                // Google
                if (!empty($settings['google_client_id'])) {
                    config([
                        'services.google.client_id'     => $settings['google_client_id'],
                        'services.google.client_secret' => $settings['google_client_secret'] ?? '',
                        'services.google.redirect'      => $settings['google_redirect'] ?? url('/auth/google/callback'),
                    ]);
                }

                // Apple
                if (!empty($settings['apple_client_id'])) {
                    config([
                        'services.apple.client_id'   => $settings['apple_client_id'],
                        'services.apple.team_id'     => $settings['apple_team_id'] ?? '',
                        'services.apple.key_id'      => $settings['apple_key_id'] ?? '',
                        'services.apple.private_key' => $settings['apple_private_key'] ?? '',
                        'services.apple.redirect'    => url('/auth/apple/callback'),
                    ]);
                }
            }
        } catch (\Exception $e) {
            // DB henüz hazır değilse sessizce geç (migrate öncesi)
        }
    }
}
