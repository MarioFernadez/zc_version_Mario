<?php

namespace App\Providers;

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
        // Siempre compartir valores por defecto seguros ANTES de intentar la BD
        view()->share('globalSettings', []);
        view()->share('globalMenus', collect());

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                // Usar remember normal en vez de forever para mayor flexibilidad local
                $settings = \Illuminate\Support\Facades\Cache::remember('global_settings', now()->addDay(), function () {
                    return \App\Models\Setting::pluck('value', 'key')->toArray();
                });
                view()->share('globalSettings', $settings ?? []);
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('menus')) {
                $menus = \Illuminate\Support\Facades\Cache::remember('global_menus', now()->addDay(), function () {
                    return \App\Models\Menu::where('is_active', true)->orderBy('order_index')->get();
                });
                view()->share('globalMenus', $menus ?? collect());
            }
        } catch (\Exception $e) {
            // Silently fail if DB is not ready - defaults already set above
        }
    }
}
