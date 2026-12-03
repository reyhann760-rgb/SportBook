<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        \Illuminate\Support\Carbon::setLocale(config('app.locale', 'id'));

        Paginator::defaultView('partials.pagination');
        Paginator::defaultSimpleView('partials.pagination');

        // Daftar kategori untuk dropdown navigasi publik.
        View::composer('partials.navbar', function ($view) {
            $view->with('navCategories', Schema::hasTable('categories') ? Category::orderBy('id')->get() : collect());
        });
    }
}
