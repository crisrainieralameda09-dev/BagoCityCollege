<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\HeroSlide;
use App\Models\NavigationItem;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin'];
    }

    public function index(): View
    {
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        $stats = [
            'total_announcements' => Announcement::count(),
            'active_announcements' => Announcement::active()->count(),
            'total_slides' => HeroSlide::count(),
            'active_slides' => HeroSlide::active()->count(),
            'total_navigation' => NavigationItem::count(),
        ];

        $recentAnnouncements = Announcement::active()->latest()->take(5)->get();
        $heroSlides = HeroSlide::active()->orderBy('sort_order')->get();

        return view('admin.dashboard', compact(
            'isSuperAdmin',
            'stats',
            'recentAnnouncements',
            'heroSlides'
        ));
    }
}
