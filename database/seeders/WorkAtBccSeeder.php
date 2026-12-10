<?php

namespace Database\Seeders;

use App\Models\WorkAtBcc;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkAtBccSeeder extends Seeder
{
    public function run(): void
    {
        WorkAtBcc::create([
            'name' => 'Faculty Positions',
            'icon' => 'fa-chalkboard-user',
            'description' => 'Teaching opportunities across various programs and departments.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        WorkAtBcc::create([
            'name' => 'Administrative Staff',
            'icon' => 'fa-user-tie',
            'description' => 'Administrative and support staff positions in college offices.',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        WorkAtBcc::create([
            'name' => 'Non-Teaching Personnel',
            'icon' => 'fa-users-gear',
            'description' => 'Technical, maintenance, and service roles within the college.',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        WorkAtBcc::create([
            'name' => 'Research Opportunities',
            'icon' => 'fa-flask',
            'description' => 'Research positions and grants for academic and applied research.',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        WorkAtBcc::create([
            'name' => 'Benefits & Compensation',
            'icon' => 'fa-hand-holding-dollar',
            'description' => 'Competitive salary packages, benefits, and professional development opportunities.',
            'sort_order' => 5,
            'is_active' => true,
        ]);
    }
}
