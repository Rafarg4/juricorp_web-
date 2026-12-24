<?php

namespace App\Providers;

use App\Models\Area;
use App\Models\ContactMessage;
use App\Models\Content;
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
        // Secciones para el menú lateral del panel.
        View::composer('admin.layouts.app', function ($view) {
            $view->with('navSections', Content::query()
                ->selectRaw('section, MIN(sort) as first_sort, COUNT(*) as total')
                ->groupBy('section')
                ->orderBy('first_sort')
                ->get());
            $view->with('unreadMessages', ContactMessage::query()->unread()->count());
        });

        // Menú «Áreas» del sitio público (principales con sus sub-áreas).
        View::composer('site.layouts.app', function ($view) {
            $view->with('navAreas', Area::query()->active()->whereNull('parent_id')->ordered()
                ->with(['children' => fn ($q) => $q->where('active', true)])
                ->get());
        });
    }
}
