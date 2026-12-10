<?php

namespace Database\Seeders;

use App\Models\GuidanceCounselingService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuidanceCounselingServiceSeeder extends Seeder
{
    public function run(): void
    {
        GuidanceCounselingService::create([
            'name' => 'Individual Counseling',
            'icon' => 'fa-user',
            'description' => 'Personalized counseling sessions to address individual student concerns and challenges.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        GuidanceCounselingService::create([
            'name' => 'Group Counseling',
            'icon' => 'fa-users',
            'description' => 'Group sessions focused on common issues like stress management and social skills.',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        GuidanceCounselingService::create([
            'name' => 'Career Guidance',
            'icon' => 'fa-compass',
            'description' => 'Help students explore career options and make informed decisions about their future.',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        GuidanceCounselingService::create([
            'name' => 'Academic Advising',
            'icon' => 'fa-book-open',
            'description' => 'Support students in their academic journey with course selection and study strategies.',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        GuidanceCounselingService::create([
            'name' => 'Mental Health Support',
            'icon' => 'fa-heart-pulse',
            'description' => 'Resources and support for students dealing with mental health concerns.',
            'sort_order' => 5,
            'is_active' => true,
        ]);
    }
}
