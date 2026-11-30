<?php

namespace Database\Seeders;

use App\Models\AcademicProgram;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AcademicProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Bachelor of Arts in English Language',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Arts in English Language program at Bago City College develops students\' proficiency in English language, literature, and communication skills. This program prepares graduates for careers in teaching, writing, translation, and other fields that require strong English language skills.',
                'benefits' => 'Students gain strong communication skills, critical thinking abilities, and a deep understanding of English literature and language. The program emphasizes practical applications through workshops, writing centers, and community engagement activities.',
                'career_opportunities' => 'Graduates can pursue careers as English teachers, writers, editors, translators, content creators, and communication specialists in various industries.',
                'duration_years' => 4,
                'sort_order' => 1,
            ],
            [
                'name' => 'Bachelor of Arts in History',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Arts in History program explores the past to understand the present and shape the future. Students study Philippine and world history, developing critical analysis skills and a deep appreciation for historical context.',
                'benefits' => 'Students develop strong research skills, analytical thinking, and the ability to interpret historical events. The program includes field trips, archival research, and community history projects.',
                'career_opportunities' => 'Graduates can work as historians, researchers, teachers, museum curators, archivists, and in government agencies focused on cultural heritage.',
                'duration_years' => 4,
                'sort_order' => 2,
            ],
            [
                'name' => 'Bachelor of Elementary Education',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Elementary Education program prepares future teachers for the elementary level. Students learn pedagogical theories, child development, and teaching methodologies for grades 1-6.',
                'benefits' => 'Students gain practical teaching experience through student teaching, develop classroom management skills, and learn to create engaging lesson plans. The program emphasizes child-centered learning approaches.',
                'career_opportunities' => 'Graduates can become elementary school teachers, educational consultants, curriculum developers, and administrators in educational institutions.',
                'duration_years' => 4,
                'sort_order' => 3,
            ],
            [
                'name' => 'Bachelor of Physical Education',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Physical Education program focuses on physical fitness, sports science, and health education. Students learn to promote physical wellness and develop athletic skills.',
                'benefits' => 'Students develop leadership skills, sports coaching abilities, and knowledge of health and wellness. The program includes practical sports training and fitness assessment.',
                'career_opportunities' => 'Graduates can work as physical education teachers, sports coaches, fitness trainers, athletic directors, and health educators.',
                'duration_years' => 4,
                'sort_order' => 4,
            ],
            [
                'name' => 'Bachelor of Secondary Education Major in Filipino',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Secondary Education Major in Filipino prepares future teachers to teach Filipino language and literature at the secondary level. Students develop expertise in Filipino linguistics, literature, and pedagogy.',
                'benefits' => 'Students gain deep knowledge of Filipino language and literature, develop teaching skills, and learn to promote Filipino culture and identity through education.',
                'career_opportunities' => 'Graduates can become secondary school teachers, Filipino language specialists, curriculum developers, and cultural advocates.',
                'duration_years' => 4,
                'sort_order' => 5,
            ],
            [
                'name' => 'Bachelor of Secondary Education Major in Mathematics',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Secondary Education Major in Mathematics prepares future mathematics teachers for the secondary level. Students develop strong mathematical knowledge and teaching methodologies.',
                'benefits' => 'Students gain advanced mathematical skills, learn effective teaching strategies, and develop the ability to make mathematics accessible and engaging for students.',
                'career_opportunities' => 'Graduates can become secondary school mathematics teachers, mathematics tutors, curriculum developers, and educational consultants.',
                'duration_years' => 4,
                'sort_order' => 6,
            ],
            [
                'name' => 'Bachelor of Secondary Education Major in Social Studies',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Secondary Education Major in Social Studies prepares future teachers to teach social studies, history, geography, and civics at the secondary level.',
                'benefits' => 'Students develop critical thinking skills about social issues, learn to analyze current events, and gain knowledge of social sciences and humanities.',
                'career_opportunities' => 'Graduates can become secondary school social studies teachers, civic educators, community development workers, and policy analysts.',
                'duration_years' => 4,
                'sort_order' => 7,
            ],
            [
                'name' => 'Bachelor of Science in Office Administration',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Science in Office Administration program prepares students for careers in office management, administration, and business operations. Students learn administrative skills, office technology, and business principles.',
                'benefits' => 'Students gain practical office skills, learn to use modern office software, and develop business management abilities. The program includes internships and real-world business projects.',
                'career_opportunities' => 'Graduates can work as office administrators, executive assistants, office managers, administrative officers, and in various corporate roles.',
                'duration_years' => 4,
                'sort_order' => 8,
            ],
            [
                'name' => 'Bachelor of Science in Criminology',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Science in Criminology program focuses on the study of crime, criminal behavior, and the criminal justice system. Students learn about law enforcement, corrections, and criminological theories.',
                'benefits' => 'Students gain knowledge of criminal justice systems, develop analytical and investigative skills, and learn about crime prevention and rehabilitation.',
                'career_opportunities' => 'Graduates can work as police officers, detectives, corrections officers, crime analysts, security consultants, and in various law enforcement agencies.',
                'duration_years' => 4,
                'sort_order' => 9,
            ],
            [
                'name' => 'Bachelor of Science in Information Systems',
                'degree_level' => 'Bachelor',
                'description' => 'The Bachelor of Science in Information Systems program focuses on the design, development, and management of information systems. Students learn about databases, networking, software development, and IT management.',
                'benefits' => 'Students gain technical skills in programming, database management, and system analysis. The program includes hands-on projects and industry internships.',
                'career_opportunities' => 'Graduates can work as software developers, system analysts, IT managers, database administrators, network administrators, and IT consultants.',
                'duration_years' => 4,
                'sort_order' => 10,
            ],
            [
                'name' => 'Teaching Certificate in Education (Supplemental)',
                'degree_level' => 'Certificate',
                'description' => 'The Teaching Certificate in Education (Supplemental) program is designed for college graduates who want to become teachers. This program provides the necessary pedagogical training and teaching credentials.',
                'benefits' => 'Students gain teaching credentials, develop classroom management skills, and learn effective teaching methodologies. The program is flexible and can be completed while working.',
                'career_opportunities' => 'Graduates can become teachers in public and private schools, educational consultants, and trainers in various educational settings.',
                'duration_years' => 2,
                'sort_order' => 11,
            ],
        ];

        foreach ($programs as $program) {
            AcademicProgram::create(array_merge($program, [
                'slug' => \Illuminate\Support\Str::slug($program['name']),
                'is_active' => true,
            ]));
        }
    }
}
