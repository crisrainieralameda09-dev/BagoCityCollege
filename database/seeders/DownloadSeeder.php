<?php

namespace Database\Seeders;

use App\Models\Download;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DownloadSeeder extends Seeder
{
    public function run(): void
    {
        Download::create([
            'title' => 'Student Handbook 2025',
            'category' => 'Policies',
            'description' => 'Comprehensive guide for students covering college policies, rules, and regulations.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Download::create([
            'title' => 'Enrollment Form',
            'category' => 'Forms',
            'description' => 'Official enrollment form for new and returning students.',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Download::create([
            'title' => 'Application for Scholarship',
            'category' => 'Forms',
            'description' => 'Application form for various scholarship programs offered by the college.',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Download::create([
            'title' => 'Course Catalog',
            'category' => 'Academic',
            'description' => 'Complete listing of courses offered across all programs and departments.',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        Download::create([
            'title' => 'Faculty Manual',
            'category' => 'Policies',
            'description' => 'Guidelines and procedures for faculty members.',
            'sort_order' => 5,
            'is_active' => true,
        ]);
    }
}
