<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Faculty'];
    }

    public function index(): View
    {
        $user = auth()->user();

        $announcements = Announcement::active()->latest()->take(5)->get();

        $memos = [
            ['title' => 'Faculty Meeting Schedule', 'date' => '2024-11-20', 'file' => 'memo1.pdf'],
            ['title' => 'Grading Guidelines AY 2024-2025', 'date' => '2024-11-15', 'file' => 'memo2.pdf'],
            ['title' => 'Academic Calendar Update', 'date' => '2024-11-10', 'file' => 'memo3.pdf'],
        ];

        return view('faculty.dashboard', compact('user', 'announcements', 'memos'));
    }
}
