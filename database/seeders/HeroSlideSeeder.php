<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Student Portal Account Support',
                'subtitle' => 'Access your student account, view grades, and manage enrollment online.',
                'image_path' => 'https://via.placeholder.com/1920x600/0056b3/FFFFFF?text=Student+Portal',
                'button_text' => 'Access Portal',
                'button_link' => '/login',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Online Document Request',
                'subtitle' => 'Request official documents online - transcripts, certificates, and more.',
                'image_path' => 'https://via.placeholder.com/1920x600/007bff/FFFFFF?text=Document+Request',
                'button_text' => 'Request Now',
                'button_link' => '#',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Payment & Enrollment Guide',
                'subtitle' => 'Complete your enrollment with our step-by-step payment and registration guide.',
                'image_path' => 'https://via.placeholder.com/1920x600/0056b3/FFFFFF?text=Payment+Guide',
                'button_text' => 'Learn More',
                'button_link' => '#',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Accredited Academic Programs',
                'subtitle' => 'Explore our accredited programs designed for academic excellence and career success.',
                'image_path' => 'https://via.placeholder.com/1920x600/007bff/FFFFFF?text=Academic+Programs',
                'button_text' => 'View Programs',
                'button_link' => '#',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }
    }
}
