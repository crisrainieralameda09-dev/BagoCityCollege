<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['How do I enroll at Bago City College?', 'Visit the Office of Admission and Registrar or check the Announcements page for enrollment schedules and requirements. New students need a fully accomplished application form and required documents.', 'enroll, enrollment, admission, registrar, apply, application, freshman, transferee', '/announcements', 'View Announcements'],
            ['What scholarships are available?', 'BCC offers TES, TDP-TES, CMSP, and the Pagtatapos School President Scholarship. View the Scholarship Programs page for details and the list of scholars.', 'scholarship, tes, tdp, cmsp, financial, grant, student financial assistance', '/scholarship-programs', 'Scholarship Programs'],
            ['What academic programs does BCC offer?', 'BCC offers programs across departments like Engineering, Education, Business, Arts and Sciences, and more. Visit the Academics page to browse all programs.', 'program, course, degree, major, academics, bs, ba, engineering, education, business', '/academics', 'Browse Programs'],
            ['How do I pay my school fees online?', 'You can pay via GCash, Maya, bank transfer, card, or at payment centers. Check the Student Payment page for the step-by-step process.', 'payment, pay, fees, tuition, online payment, gcash, maya, bill', '/student-payment', 'Student Payment'],
            ['How do I log in to the student portal?', 'Use the Student Portal Login (ScholasTech) from the Students menu or the portal links in the header for grade viewing, class records, and more.', 'login, log in, student portal, scholastech, grade, grades, account, sign in', '/scholastech/student', 'Student Login'],
            ['Where can I find the college directory?', 'The Directory page lists college officials and their contact information by department.', 'directory, contact, phone, email, official, faculty contact, who is', '/directory', 'View Directory'],
            ['What is the college vision and mission?', 'You can read the official Vision and Mission statements on the Mission & Vision page.', 'vision, mission, goal, objective', '/mission-vision', 'Mission & Vision'],
            ['Who is the college president?', 'Learn about the College President, their message, biography, and background on the Office of the College President page.', 'president, rector, message, biography', '/office-of-the-president', 'College President'],
            ['Where is the college located and what are office hours?', 'Visit the Office of Administration page for the college address, office hours, and contact details.', 'location, address, where, hours, office, administration, contact us', '/office-of-administration', 'Office of Administration'],
            ['How do I download school forms and documents?', 'The Downloads page has official forms, templates, and documents available for students and visitors.', 'download, form, forms, document, template, brochure, file', '/downloads', 'Downloads'],
            ['What student organizations are in the campus?', 'BCC has various clubs and organizations including student government, academic clubs, cultural groups, and sports teams. See the Student Organizations page.', 'organization, club, org, student government, join, extracurricular', '/student-organizations', 'Student Organizations'],
            ['What services does the Office of Student Affairs offer?', 'The Office of Student Affairs handles student concerns, organizations, and campus life. Visit their page for details and services.', 'student affairs, osa, concern, complaint, campus life', '/office-of-student-affairs', 'Student Affairs'],
            ['What do I do in case of an emergency on campus?', 'The Emergency Response page lists emergency units, hotlines, and protocols for on-campus emergencies.', 'emergency, urgent, ambulance, fire, police, hotline, accident, danger', '/emergency-response', 'Emergency Response'],
            ['How do I apply for a job at BCC?', 'Check the Work at BCC page for job openings, requirements, and how to submit your application.', 'job, work, employment, career, vacancy, hiring, apply for job', '/work-at-bcc', 'Work at BCC'],
            ['Does BCC offer guidance and counseling?', 'Yes — the Guidance and Counseling office provides personal, academic, and career counseling services. Visit their page for details.', 'counseling, guidance, therapist, mental health, personal problem', '/guidance-counseling', 'Guidance & Counseling'],
            ['What is the BCC Chronicle?', 'The BCC Chronicle is the campus publication featuring student stories and announcements. See the latest on the Chronicle page.', 'chronicle, publication, news, student story', '/bcc-chronicle', 'BCC Chronicle'],
            ['Where can I see the college yearbook?', 'The College Yearbook page showcases the annual publication of BCC memories and graduates.', 'yearbook, annual, publication, memories', '/college-yearbook', 'College Yearbook'],
            ['How do I contact the alumni network?', 'BCC alumni can connect through the Alumni Network portal.', 'alumni, graduate, former student', 'https://alumni.bagocitycollege.com/', 'Alumni Network'],
            ['What are the support services available?', 'BCC provides various support services for students and visitors. Check the Support Services page for the full list.', 'support, help, assistance, services, library, canteen', '/support-services', 'Support Services'],
            ['How can I get to the BCC Interactive portal?', 'The BCC Interactive portal links to faculty tools like Class Master, Test Master, Grade Viewer, and more from the header menu.', 'interactive, faculty, class master, test master, grade viewer, portal', '#bcc-portal', 'Open BCC Interactive'],
        ];

        foreach ($faqs as $i => $faq) {
            Faq::updateOrCreate(
                ['question' => $faq[0]],
                [
                    'answer' => $faq[1],
                    'keywords' => $faq[2],
                    'url' => $faq[3],
                    'link_label' => $faq[4],
                    'sort_order' => $i,
                    'is_active' => true,
                ]
            );
        }
    }
}
