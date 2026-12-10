<?php

namespace Database\Seeders;

use App\Models\DirectoryItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DirectoryItemSeeder extends Seeder
{
    public function run(): void
    {
        DirectoryItem::create([
            'department' => 'Office of the College President',
            'head_name' => 'Dr. Rowena V. Bañes',
            'head_position' => 'College President',
            'phone' => '(034) 441-1234',
            'email' => 'president@bagocitycollege.edu.ph',
            'location' => 'Main Building, 2nd Floor',
            'icon' => 'fa-user-tie',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        DirectoryItem::create([
            'department' => 'Office of Academic Affairs',
            'head_name' => 'Prof. Maria Santos',
            'head_position' => 'VP for Academic Affairs',
            'phone' => '(034) 441-1235',
            'email' => 'academic@bagocitycollege.edu.ph',
            'location' => 'Admin Building, 1st Floor',
            'icon' => 'fa-graduation-cap',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        DirectoryItem::create([
            'department' => 'Office of Administrative Affairs',
            'head_name' => 'Mr. Jose Dela Cruz',
            'head_position' => 'VP for Administrative & Finance',
            'phone' => '(034) 441-1236',
            'email' => 'admin@bagocitycollege.edu.ph',
            'location' => 'Admin Building, Ground Floor',
            'icon' => 'fa-building',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        DirectoryItem::create([
            'department' => 'Office of Student Affairs',
            'head_name' => 'Mrs. Ana Reyes',
            'head_position' => 'Dean of Students',
            'phone' => '(034) 441-1237',
            'email' => 'studentaffairs@bagocitycollege.edu.ph',
            'location' => 'Student Center, 1st Floor',
            'icon' => 'fa-users',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        DirectoryItem::create([
            'department' => 'Office of the Registrar',
            'head_name' => 'Ms. Maria Clara',
            'head_position' => 'Registrar',
            'phone' => '(034) 441-1238',
            'email' => 'registrar@bagocitycollege.edu.ph',
            'location' => 'Registrar Building, 1st Floor',
            'icon' => 'fa-book-open',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        DirectoryItem::create([
            'department' => 'Guidance and Counseling Center',
            'head_name' => 'Dr. Pedro Santos',
            'head_position' => 'Head Counselor',
            'phone' => '(034) 441-1239',
            'email' => 'counseling@bagocitycollege.edu.ph',
            'location' => 'Student Center, 2nd Floor',
            'icon' => 'fa-heart-pulse',
            'sort_order' => 6,
            'is_active' => true,
        ]);

        DirectoryItem::create([
            'department' => 'Career Development Center',
            'head_name' => 'Mr. Roberto Garcia',
            'head_position' => 'Career Services Coordinator',
            'phone' => '(034) 441-1240',
            'email' => 'career@bagocitycollege.edu.ph',
            'location' => 'Student Center, 3rd Floor',
            'icon' => 'fa-briefcase',
            'sort_order' => 7,
            'is_active' => true,
        ]);

        DirectoryItem::create([
            'department' => 'Library',
            'head_name' => 'Librarian Cruz',
            'head_position' => 'Chief Librarian',
            'phone' => '(034) 441-1241',
            'email' => 'library@bagocitycollege.edu.ph',
            'location' => 'Library Building, Ground Floor',
            'icon' => 'fa-book',
            'sort_order' => 8,
            'is_active' => true,
        ]);

        DirectoryItem::create([
            'department' => 'Information Technology Services',
            'head_name' => 'Engr. James Tan',
            'head_position' => 'ICT Director',
            'phone' => '(034) 441-1242',
            'email' => 'ict@bagocitycollege.edu.ph',
            'location' => 'ICT Building, 1st Floor',
            'icon' => 'fa-laptop',
            'sort_order' => 9,
            'is_active' => true,
        ]);
    }
}
