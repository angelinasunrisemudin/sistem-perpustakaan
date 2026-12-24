<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        View::composer('*', function ($view) {
            static $setting = false;

            if ($setting === false) {
                $setting = Schema::hasTable('settings') ? Setting::first() : null;
            }

            $view->with('setting', $setting);
        });

        View::composer('layouts.app', function ($view) {
            $switchUsers = Schema::hasTable('users')
                ? User::query()->select(['id', 'name', 'role'])->orderBy('name')->get()
                : collect();

            $view->with('switchUsers', $switchUsers);
        });
    }
}
