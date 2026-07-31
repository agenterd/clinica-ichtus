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
        \Illuminate\Support\Facades\URL::forceRootUrl(config('app.url'));

        if ($this->app->runningInConsole()) {
            return;
        }

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('menu_items')) {
                \Illuminate\Support\Facades\DB::statement('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');
            }
        } catch (\Throwable) {
            // BD no disponible aún
        }
    }
}
