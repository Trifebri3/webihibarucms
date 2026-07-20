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

    public function boot(): void
    {
        view()->composer('layout.header', function ($view) {
            $programsNavbar = \App\Models\Program::orderBy('nama', 'asc')->get();
            $view->with('programsNavbar', $programsNavbar);
        });
    }
}
