<?php

namespace App\Providers;

use App\Models\NavigationItem;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        View::composer('admin.partials.sidebar', function (BladeView $view): void {
            if (! auth()->user()?->hasRole('Super Admin')) {
                return;
            }

            $moduleDropdowns = NavigationItem::query()
                ->topLevel()
                ->where('type', 'dropdown')
                ->whereIn('label', ['Students', 'EXTENSION & COMMUNITY'])
                ->with('children')
                ->get()
                ->keyBy(fn (NavigationItem $item): string => $item->location.':'.strtolower($item->label));

            $view->with('moduleDropdowns', $moduleDropdowns);
        });
    }
}
