<?php

namespace Database\Seeders;

use App\Models\CareerService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CareerServiceSeeder extends Seeder
{
    public function run(): void
    {
        CareerService::create([
            'name' => 'Job Placement Assistance',
            'icon' => 'fa-briefcase',
            'description' => 'Help students find employment opportunities and connect with potential employers.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        CareerService::create([
            'name' => 'Career Counseling',
            'icon' => 'fa-user-graduate',
            'description' => 'One-on-one guidance to help students choose the right career path and achieve their goals.',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        CareerService::create([
            'name' => 'Resume & Interview Workshop',
            'icon' => 'fa-file-lines',
            'description' => 'Workshops on resume writing, cover letters, and interview preparation.',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        CareerService::create([
            'name' => 'Job Fairs & Recruitment',
            'icon' => 'fa-users',
            'description' => 'Organize job fairs and recruitment events connecting students with employers.',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        CareerService::create([
            'name' => 'Internship Programs',
            'icon' => 'fa-handshake',
            'description' => 'Facilitate internship opportunities for students to gain practical experience.',
            'sort_order' => 5,
            'is_active' => true,
        ]);
    }
}
