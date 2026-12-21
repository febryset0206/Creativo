<?php

namespace App\Providers;

use App\Models\MainCategory;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(
            ['layouts.app', 'pages.dashboard'],
            function ($view) {
                $categories = MainCategory::with('subCategories')
                    ->orderBy('sort_order')
                    ->get();

                $view->with('mainCategories', $categories);
                // Dipakai titik merah di ikon lonceng pada header layout.
                $view->with(
                    'unreadNotifications',
                    auth()->check() ? auth()->user()->unreadNotifications()->count() : 0
                );
            }
        );

        URL::forceRootUrl(request()->getSchemeAndHttpHost());
    }
}