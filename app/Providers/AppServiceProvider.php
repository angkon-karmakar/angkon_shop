<?php

namespace App\Providers;

use App\Models\Category;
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
            try {
                $navCategories = Category::query()->orderBy('sort_order')->get();
            } catch (Throwable) {
                $navCategories = collect();
            }

            $view->with('navCategories', $navCategories);
        });
    }
}
