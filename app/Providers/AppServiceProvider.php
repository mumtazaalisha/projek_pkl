<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Testimonial;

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
    view()->composer('*', function ($view) {
        $testimonials = Testimonial::orderBy('rating', 'desc')->latest()->get();
        $view->with('testimonials', $testimonials);
    });
}
}
