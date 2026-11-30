<?php

return [
    'student-payment' => [
        'label' => 'Student Payment',
        'payload' => [
            'banner_subtitle' => 'Pay your tuition and school fees conveniently through our online payment channels.',
            'poster_badge' => 'Bago City College',
            'poster_title' => "Pay Your Fees\nOnline, Anytime.",
            'poster_text' => 'Settle tuition, miscellaneous fees, and other school charges through our accredited online payment channels — fast, secure, and convenient.',
            'methods_label' => 'Accepted Payment Methods',
            'methods' => [
                ['icon' => 'fa-mobile-alt', 'label' => 'GCash'],
                ['icon' => 'fa-wallet', 'label' => 'Maya'],
                ['icon' => 'fa-university', 'label' => 'Bank Transfer'],
                ['icon' => 'fa-credit-card', 'label' => 'Card Payment'],
                ['icon' => 'fa-cash-register', 'label' => 'Payment Center'],
            ],
            'steps_label' => 'How It Works',
            'steps_title' => 'Online Payment Process',
            'steps' => [
                ['icon' => 'fa-file-invoice-dollar', 'title' => 'Get Your Billing Statement', 'text' => "Secure your latest billing statement or assessment from the Registrar or Cashier's Office."],
                ['icon' => 'fa-list-check', 'title' => 'Check the Amount Due', 'text' => 'Review the total amount, due date, and included charges before proceeding to payment.'],
                ['icon' => 'fa-credit-card', 'title' => 'Choose a Payment Method', 'text' => 'Select your preferred channel — GCash, Maya, bank transfer, card, or visit the on-campus Payment Center.'],
                ['icon' => 'fa-paper-plane', 'title' => 'Complete the Payment', 'text' => 'Follow the instructions of your chosen payment channel and keep your official receipt.'],
                ['icon' => 'fa-receipt', 'title' => 'Submit Proof of Payment', 'text' => "Submit your receipt or transaction reference to the Cashier's Office for posting and validation."],
            ],
            'note_text' => "Payment details, fees, and accredited channels are subject to change. Please verify with the Cashier's Office for the latest payment instructions.",
        ],
    ],

    'office-of-student-affairs' => [
        'label' => 'Office of Student Affairs',
        'payload' => [
            'banner_subtitle' => 'Fostering student welfare, leadership, and campus engagement at Bago City College.',
            'about_label' => 'About the Office',
            'about_title' => 'Serving Every Student',
            'about_text' => "The Office of Student Affairs (OSA) is the primary office dedicated to the holistic development and welfare of every Bago City College student. It serves as the bridge between the students and the institution, ensuring that student voices are heard and their needs are addressed.\n\nThrough its various programs and services, the OSA promotes leadership, discipline, school spirit, and meaningful campus involvement. It coordinates student organizations, campus activities, and student welfare programs that enrich the college experience beyond the classroom.\n\nWhether you need assistance with student concerns, want to join a campus organization, or simply wish to get involved in college life, the Office of Student Affairs is here to help.",
            'office_location' => 'Student Affairs Office, Bago City College, Bago City, Negros Occidental',
            'office_hours' => 'Monday – Friday, 8:00 AM – 5:00 PM',
            'office_phone' => 'Office landline (details coming soon)',
            'tip_text' => 'Students are encouraged to visit the office for concerns, organization accreditation, and activity proposals.',
            'services_label' => 'What We Offer',
            'services_title' => 'Student Affairs Services',
            'services' => [
                ['icon' => 'fa-users', 'title' => 'Student Organizations', 'text' => 'Registration, accreditation, and coordination of campus clubs and organizations.', 'url' => '/student-organizations'],
                ['icon' => 'fa-hand-holding-heart', 'title' => 'Student Welfare', 'text' => 'Assistance and support for student concerns and welfare cases.', 'url' => '#'],
                ['icon' => 'fa-calendar-alt', 'title' => 'Campus Activities', 'text' => 'Planning and approval of intramurals, convocations, and campus events.', 'url' => '#'],
                ['icon' => 'fa-comments', 'title' => 'Guidance & Counseling', 'text' => 'Personal, academic, and career guidance services for students.', 'url' => '/guidance-counseling'],
            ],
        ],
    ],

    'student-organizations' => [
        'label' => 'Student Organizations',
        'payload' => [
            'banner_subtitle' => 'Clubs, organizations, and student groups that make campus life at Bago City College vibrant and engaging.',
            'section_label' => 'Join the Community',
            'section_title' => 'Find Your Organization',
            'section_intro' => 'Bago City College hosts a wide range of student organizations — academic, cultural, sports, and special interest. Find your passion and get involved.',
            'organizations' => [
                ['icon' => 'fa-landmark', 'title' => 'Student Government Council', 'text' => 'The official student government representing the student body in college governance and activities.'],
                ['icon' => 'fa-book-open', 'title' => 'Academic & Departmental Clubs', 'text' => 'Subject-based organizations for each college department and academic program.'],
                ['icon' => 'fa-music', 'title' => 'Cultural & Arts Organizations', 'text' => 'Bands, dance troupes, theater groups, and organizations celebrating Philippine and local culture.'],
                ['icon' => 'fa-futbol', 'title' => 'Sports & Athletic Clubs', 'text' => 'Basketball, volleyball, football, chess, and other competitive sports teams and clubs.'],
                ['icon' => 'fa-hands-helping', 'title' => 'Community Service & Advocacy', 'text' => 'Organizations focused on outreach, volunteerism, and causes that matter to the community.'],
                ['icon' => 'fa-laptop-code', 'title' => 'Special Interest Groups', 'text' => 'Tech, gaming, photography, blogging, and other hobby-based student communities.'],
            ],
            'recog_label' => 'Start Something New',
            'recog_title' => 'Recognize Your Organization',
            'recog_text' => 'Have a club or organization in mind? The Office of Student Affairs assists student groups with accreditation, activity proposals, and campus event coordination.',
            'recog_button' => 'Visit Office of Student Affairs',
            'recog_url' => '/office-of-student-affairs',
            'requirements_label' => 'Requirements',
            'requirements' => [
                'Minimum of 10 student members',
                'Faculty adviser endorsement',
                'Organization constitution and bylaws',
                'Registration at the Office of Student Affairs',
            ],
        ],
    ],

    'bcc-chronicle' => [
        'label' => 'The BCC Chronicle',
        'payload' => [
            'banner_subtitle' => 'The student voice of Bago City College — stories, announcements, and campus happenings.',
            'section_label' => 'Latest Stories',
            'section_title' => 'From the Chronicle',
            'empty_title' => 'No stories yet',
            'empty_text' => 'The BCC Chronicle will feature the latest campus stories and announcements soon.',
        ],
    ],

    'college-yearbook' => [
        'label' => 'College Yearbook',
        'payload' => [
            'banner_subtitle' => 'Capture the memories, milestones, and moments that define your Bago City College journey.',
            'title' => 'BCC Yearbook',
            'text' => "The Bago City College Yearbook is a celebration of our students, organizations, events, and achievements throughout the school year. It preserves the memories of campus life — from orientation and academics to organizations, sports, and special occasions.\n\nThe yearbook is published annually and is distributed to students during the closing exercises. Watch this space for the latest yearbook edition and highlights.",
            'note_text' => 'Yearbook orders and inquiries will be announced through official college channels.',
        ],
    ],
];
