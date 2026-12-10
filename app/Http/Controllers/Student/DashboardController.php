<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Student'];
    }

    public function index(): View
    {
        $user = auth()->user();

        $announcements = Announcement::active()->latest()->take(5)->get();

        $grades = [
            ['subject' => 'Mathematics 101', 'grade' => '1.25', 'units' => 3],
            ['subject' => 'English 101', 'grade' => '1.50', 'units' => 3],
            ['subject' => 'Physics 101', 'grade' => '1.75', 'units' => 3],
            ['subject' => 'Computer Science 101', 'grade' => '1.00', 'units' => 3],
        ];

        $enrollmentStatus = [
            'status' => 'Enrolled',
            'semester' => 'Second Semester AY 2024-2025',
            'total_units' => 18,
            'total_fees' => '₱15,000.00',
            'balance' => '₱5,000.00',
        ];

        $documentRequests = [
            ['type' => 'Transcript of Records', 'status' => 'Approved', 'date' => '2024-11-20'],
            ['type' => 'Certificate of Enrollment', 'status' => 'Approved', 'date' => '2024-11-15'],
        ];

        return view('student.dashboard', compact(
            'user',
            'announcements',
            'grades',
            'enrollmentStatus',
            'documentRequests'
        ));
    }
}
