<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Information System',
                'slug' => 'information-system',
                'tagline' => 'Shaping the Future of Technology',
                'description' => 'The Department of Information System offers comprehensive programs in computer science, information technology, and related fields. Our curriculum is designed to prepare students for careers in software development, data analysis, cybersecurity, and IT management.',
                'curriculum' => 'Core courses include Programming, Database Management, Network Administration, Web Development, Data Structures, Algorithms, and Information Systems Analysis. Electives cover areas like Artificial Intelligence, Machine Learning, Cloud Computing, and Cybersecurity.',
                'career_opportunities' => 'Graduates can pursue careers as software developers, system analysts, IT managers, database administrators, network administrators, cybersecurity specialists, and IT consultants.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Teacher Education',
                'slug' => 'teacher-education',
                'tagline' => 'Nurturing Future Educators',
                'description' => 'The Department of Teacher Education prepares aspiring educators with the knowledge, skills, and values needed to become effective teachers. Our programs emphasize pedagogical excellence, child development, and educational leadership.',
                'curriculum' => 'Core courses include Educational Psychology, Curriculum Development, Teaching Methodologies, Assessment and Evaluation, Classroom Management, and Educational Technology. Specializations available in Elementary, Secondary, and Special Education.',
                'career_opportunities' => 'Graduates can become teachers in public and private schools, educational consultants, curriculum developers, school administrators, and educational policy makers.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Criminology',
                'slug' => 'criminology',
                'tagline' => 'Upholding Justice and Public Safety',
                'description' => 'The Department of Criminology provides students with a comprehensive understanding of crime, criminal behavior, and the criminal justice system. Our program prepares graduates for careers in law enforcement, corrections, and criminal justice administration.',
                'curriculum' => 'Core courses include Criminological Theories, Criminal Law, Criminal Procedure, Corrections, Juvenile Justice, Crime Analysis, and Forensic Science. Electives cover areas like Cybercrime, Terrorism, and Restorative Justice.',
                'career_opportunities' => 'Graduates can work as police officers, detectives, corrections officers, crime analysts, probation officers, security consultants, and in various law enforcement agencies.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Arts',
                'slug' => 'arts',
                'tagline' => 'Cultivating Creativity and Expression',
                'description' => 'The Department of Arts offers programs that foster creativity, critical thinking, and cultural appreciation. Our curriculum combines traditional artistic techniques with contemporary approaches to prepare students for diverse careers in the arts.',
                'curriculum' => 'Core courses include Art History, Drawing, Painting, Sculpture, Digital Art, Photography, Graphic Design, and Art Education. Electives cover areas like Animation, Game Design, Fashion Design, and Performing Arts.',
                'career_opportunities' => 'Graduates can pursue careers as artists, designers, art teachers, graphic designers, illustrators, art directors, and in various creative industries.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['slug' => $department['slug']],
                $department
            );
        }
    }
}
