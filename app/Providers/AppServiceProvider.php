<?php

namespace App\Providers;

use App\Models\PengaturanLaundry;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(['layouts.laundry', 'auth.login'], function ($view) {
            $pengaturan = Schema::hasTable('pengaturan_laundry')
                ? PengaturanLaundry::current()
                : null;

            $view->with('pengaturanLaundry', $pengaturan);
        });
    }
}
