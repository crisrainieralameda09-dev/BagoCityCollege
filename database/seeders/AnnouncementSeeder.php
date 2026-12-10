<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@bagocitycollege.edu.ph')->first();

        $announcements = [
            [
                'title' => 'Enrollment for Second Semester AY 2024-2025 Now Open',
                'content' => 'Bago City College is now accepting enrollees for the Second Semester of Academic Year 2024-2025. Visit the Registrar\'s Office or apply online through our student portal.',
                'image_path' => 'https://via.placeholder.com/400x300/0056b3/FFFFFF?text=Enrollment',
                'publishing_department' => 'Office of the College Registrar',
                'published_date' => now()->subDays(5),
                'is_featured' => true,
                'is_active' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'BCC Launches New Scholarship Program for Incoming Freshmen',
                'content' => 'In partnership with the City Government, Bago City College introduces a new scholarship program covering tuition and miscellaneous fees for qualified incoming freshmen students.',
                'image_path' => 'https://via.placeholder.com/400x300/007bff/FFFFFF?text=Scholarship',
                'publishing_department' => 'Scholarship Office',
                'published_date' => now()->subDays(10),
                'is_featured' => true,
                'is_active' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'College Week Celebration Schedule Announced',
                'content' => 'Join us for the annual College Week celebration featuring academic competitions, cultural presentations, sports activities, and various student organization events.',
                'image_path' => 'https://via.placeholder.com/400x300/0056b3/FFFFFF?text=College+Week',
                'publishing_department' => 'Office for Student Affairs',
                'published_date' => now()->subDays(15),
                'is_featured' => false,
                'is_active' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'Extension of Library Hours for Examination Period',
                'content' => 'The College Library will extend its operating hours during the final examination period to accommodate students preparing for their exams.',
                'image_path' => 'https://via.placeholder.com/400x300/007bff/FFFFFF?text=Library+Hours',
                'publishing_department' => 'College Library',
                'published_date' => now()->subDays(20),
                'is_featured' => false,
                'is_active' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'Call for Research Abstracts - BCC Research Journal',
                'content' => 'The Institutional Research Office is accepting research abstracts for publication in the upcoming issue of the BCC Research Journal.',
                'image_path' => 'https://via.placeholder.com/400x300/0056b3/FFFFFF?text=Research+Journal',
                'publishing_department' => 'Institutional Research Office',
                'published_date' => now()->subDays(25),
                'is_featured' => false,
                'is_active' => true,
                'created_by' => $admin?->id,
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }
    }
}
