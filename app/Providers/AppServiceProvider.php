<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view): void {
            $defaults = [
                'office_address' => 'Kantor Desa Sialanguan',
                'office_hours' => 'Senin - Jumat, 08.00 - 15.00',
                'admin_name' => 'Admin Website Desa',
                'admin_phone' => '081234567890',
                'admin_email' => 'admin@sialanguan.desa',
                'facebook_url' => '',
                'instagram_url' => '',
                'market_duration_days' => '7',
            ];

            try {
                $settings = collect($defaults)
                    ->map(fn (?string $default, string $key) => SiteSetting::valueFor($key, $default))
                    ->all();
            } catch (Throwable) {
                $settings = $defaults;
            }

            $view->with('siteSettings', $settings);
        });
    }
}
