<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Top Utility Bar items
        $bccInteractive = NavigationItem::create([
            'label' => 'BCC Interactive',
            'type' => 'dropdown',
            'location' => 'top',
            'sort_order' => 1,
        ]);

        NavigationItem::create([
            'label' => 'BCC Interactive Guide',
            'url' => '#bcc-portal',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $bccInteractive->id,
            'sort_order' => 2,
        ]);

        $students = NavigationItem::create([
            'label' => 'Students',
            'type' => 'dropdown',
            'location' => 'top',
            'sort_order' => 2,
        ]);

        NavigationItem::create([
            'label' => 'Student Portal Login',
            'url' => '#bcc-student-portal',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $students->id,
            'sort_order' => 0,
        ]);

        NavigationItem::create([
            'label' => 'Student Accounts',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $students->id,
            'sort_order' => 1,
        ]);

        NavigationItem::create([
            'label' => 'Payment Centers',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $students->id,
            'sort_order' => 2,
        ]);

        NavigationItem::create([
            'label' => 'Office for Student Affairs',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $students->id,
            'sort_order' => 3,
        ]);

        NavigationItem::create([
            'label' => 'Student Organizations',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $students->id,
            'sort_order' => 4,
        ]);

        NavigationItem::create([
            'label' => 'The BCC Chronicle',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $students->id,
            'sort_order' => 5,
        ]);

        NavigationItem::create([
            'label' => 'College Yearbook',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $students->id,
            'sort_order' => 6,
        ]);

        $giving = NavigationItem::create([
            'label' => 'Giving',
            'type' => 'dropdown',
            'location' => 'top',
            'sort_order' => 4,
        ]);

        NavigationItem::create([
            'label' => 'Scholarship Grants',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $giving->id,
            'sort_order' => 1,
        ]);

        NavigationItem::create([
            'label' => 'Alumni Endowment',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $giving->id,
            'sort_order' => 2,
        ]);

        $onlineAppointment = NavigationItem::create([
            'label' => 'Online Appointment',
            'type' => 'dropdown',
            'location' => 'top',
            'sort_order' => 5,
        ]);

        NavigationItem::create([
            'label' => 'Registrar Appointment',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $onlineAppointment->id,
            'sort_order' => 1,
        ]);

        NavigationItem::create([
            'label' => 'Cashier & Accounting',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $onlineAppointment->id,
            'sort_order' => 2,
        ]);

        $alumni = NavigationItem::create([
            'label' => 'Alumni',
            'type' => 'dropdown',
            'location' => 'top',
            'sort_order' => 6,
        ]);

        NavigationItem::create([
            'label' => 'Alumni Tracer',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $alumni->id,
            'sort_order' => 1,
        ]);

        NavigationItem::create([
            'label' => 'Alumni Association',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $alumni->id,
            'sort_order' => 2,
        ]);

        $enrollAtBcc = NavigationItem::create([
            'label' => 'Enroll at BCC',
            'type' => 'dropdown',
            'location' => 'top',
            'sort_order' => 7,
        ]);

        NavigationItem::create([
            'label' => 'Admission Requirements',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $enrollAtBcc->id,
            'sort_order' => 1,
        ]);

        NavigationItem::create([
            'label' => 'Online Application',
            'url' => '#',
            'type' => 'link',
            'location' => 'top',
            'parent_id' => $enrollAtBcc->id,
            'sort_order' => 2,
        ]);

        // Main Navigation Bar items
        $bagoCityCollege = NavigationItem::create([
            'label' => 'BAGO CITY COLLEGE',
            'type' => 'dropdown',
            'location' => 'main',
            'sort_order' => 1,
        ]);

        $bccItems = [
            'About Bago City College',
            'History & Mandate',
            'Mission & Vision',
            'Office of the College President',
            'Institutional Officers',
            'Institutional Support Services',
            'Quality Assurance @ BCC',
            'Career Development & Placement',
            'Guidance and Counseling Center',
            'Work at BCC',
            'Directory',
            'Downloads',
        ];

        foreach ($bccItems as $index => $item) {
            NavigationItem::create([
                'label' => $item,
                'url' => match ($item) {
                    'About Bago City College' => '/about',
                    'History & Mandate' => '/history-mandate',
                    'Mission & Vision' => '/mission-vision',
                    'Office of the College President' => '/office-of-the-president',
                    'Institutional Officers' => '/institutional-officers',
                    'Institutional Support Services' => '/support-services',
                    'Quality Assurance @ BCC' => '/quality-assurance',
                    'Career Development & Placement' => '/career-development',
                    'Guidance and Counseling Center' => '/guidance-counseling',
                    'Work at BCC' => '/work-at-bcc',
                    'Directory' => '/directory',
                    'Downloads' => '/downloads',
                    default => '#',
                },
                'type' => 'link',
                'location' => 'main',
                'parent_id' => $bagoCityCollege->id,
                'sort_order' => $index + 1,
            ]);
        }

        $academics = NavigationItem::create([
            'label' => 'ACADEMICS',
            'type' => 'dropdown',
            'location' => 'main',
            'sort_order' => 2,
        ]);

        $academicItems = [
            'Bachelor of Arts in English Language',
            'Bachelor of Arts in History',
            'Bachelor of Elementary Education',
            'Bachelor of Physical Education',
            'Bachelor of Secondary Education Major in Filipino',
            'Bachelor of Secondary Education Major in Mathematics',
            'Bachelor of Secondary Education Major in Social Studies',
            'Bachelor of Science in Office Administration',
            'Bachelor of Science in Criminology',
            'Bachelor of Science in Information Systems',
            'Teaching Certificate in Education (Supplemental)',
        ];

        foreach ($academicItems as $index => $item) {
            $slug = \Illuminate\Support\Str::slug($item);
            NavigationItem::create([
                'label' => $item,
                'url' => '/academics/' . $slug,
                'type' => 'link',
                'location' => 'main',
                'parent_id' => $academics->id,
                'sort_order' => $index + 1,
            ]);
        }

        $admissions = NavigationItem::create([
            'label' => 'ADMISSIONS & SCHOLARSHIPS',
            'type' => 'dropdown',
            'location' => 'main',
            'sort_order' => 3,
        ]);

        NavigationItem::create([
            'label' => 'Office of Admission',
            'url' => '/office-of-administration',
            'type' => 'link',
            'location' => 'main',
            'parent_id' => $admissions->id,
            'sort_order' => 0,
        ]);

        NavigationItem::create([
            'label' => 'Freshmen & Transferees',
            'url' => '#',
            'type' => 'link',
            'location' => 'main',
            'parent_id' => $admissions->id,
            'sort_order' => 1,
        ]);

        NavigationItem::create([
            'label' => 'Free Higher Education (UniFAST / TES)',
            'url' => '#',
            'type' => 'link',
            'location' => 'main',
            'parent_id' => $admissions->id,
            'sort_order' => 2,
        ]);

        NavigationItem::create([
            'label' => 'City Government Scholarships',
            'url' => '#',
            'type' => 'link',
            'location' => 'main',
            'parent_id' => $admissions->id,
            'sort_order' => 3,
        ]);

        $extension = NavigationItem::create([
            'label' => 'EXTENSION & COMMUNITY',
            'type' => 'dropdown',
            'location' => 'main',
            'sort_order' => 4,
        ]);

        NavigationItem::create([
            'label' => 'Community Extension Services',
            'url' => '#',
            'type' => 'link',
            'location' => 'main',
            'parent_id' => $extension->id,
            'sort_order' => 1,
        ]);

        NavigationItem::create([
            'label' => 'External Linkages',
            'url' => '#',
            'type' => 'link',
            'location' => 'main',
            'parent_id' => $extension->id,
            'sort_order' => 2,
        ]);

        $research = NavigationItem::create([
            'label' => 'RESEARCH',
            'type' => 'dropdown',
            'location' => 'main',
            'sort_order' => 5,
        ]);

        NavigationItem::create([
            'label' => 'Institutional Research Office',
            'url' => '#',
            'type' => 'link',
            'location' => 'main',
            'parent_id' => $research->id,
            'sort_order' => 1,
        ]);

        NavigationItem::create([
            'label' => 'BCC Research Journal',
            'url' => '#',
            'type' => 'link',
            'location' => 'main',
            'parent_id' => $research->id,
            'sort_order' => 2,
        ]);
    }
}
