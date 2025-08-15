<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;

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
     if (Auth::check() && Auth::user()->role) {
    $menus = Auth::user()
        ->role
        ->menus()
        ->whereNull('parent_id')
        ->with('children')
        ->orderBy('order')
        ->get();
} else {
    $menus = collect(); // kosongkan menu
}

    $view->with('menus', $menus);

    });
    }
}
