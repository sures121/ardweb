<?php

namespace App\Providers;

use App\Models\Site;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    private $menuItems;
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $site = Site::first();
        $general = json_decode($site->general);
        $social = json_decode($site->social);
        $this->menuItems = [
            'general' => $general,
            'social' => $social
        ];
        view()->composer('layouts.front', function ($view) {
            $view->with(['contents' => $this->menuItems]);
        });
    }
}
