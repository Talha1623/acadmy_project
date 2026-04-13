<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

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
        if (! Schema::hasTable('settings')) {
            view()->share('sidebarTitle', 'Fixit POS');
            view()->share('sidebarPanel', 'ADMIN PANEL');
            view()->share('sidebarLogoUrl', null);

            return;
        }

        $settings = Setting::query()
            ->whereIn('key', ['sidebar_title', 'sidebar_panel', 'sidebar_logo'])
            ->pluck('value', 'key');

        view()->share('sidebarTitle', $settings->get('sidebar_title', 'Fixit POS'));
        view()->share('sidebarPanel', $settings->get('sidebar_panel', 'ADMIN PANEL'));
        view()->share(
            'sidebarLogoUrl',
            $settings->get('sidebar_logo') ? asset('storage/' . $settings->get('sidebar_logo')) : null
        );
    }
}
