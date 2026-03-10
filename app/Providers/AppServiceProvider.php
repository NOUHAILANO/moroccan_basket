<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // <--- T-akdi 100% men had l-import!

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
        // Had s-ster howa li tay-khalli l-pagination t-ji m9adda b Tailwind
        Paginator::useTailwind();
    }
}