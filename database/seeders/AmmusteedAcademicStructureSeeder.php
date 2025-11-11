<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\AcademicProgram;

class AmmusteedAcademicStructureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Faculties
        $faculties = [
            [
                'name' => 'Faculty of Applied Sciences and Technology',
                'code' => 'FAST',
                'description' => 'Faculty focusing on applied sciences and technological innovation',
                'dean' => 'Prof. Dr. Samuel Asante',
                'contact_email' => 'fast@aamusted.edu.gh',
                'is_active' => true
            ],
            [
                'name' => 'Faculty of Business and Management Studies',
                'code' => 'FBMS',
                'description' => 'Faculty dedicated to business education and management studies',
                'dean' => 'Prof. Dr. Mary Osei',
                'contact_email' => 'fbms@aamusted.edu.gh',
                'is_active' => true
            ],
            [
                'name' => 'Faculty of Engineering',
                'code' => 'FOE',
                'description' => 'Faculty of Engineering offering various engineering disciplines',
                'dean' => 'Prof. Eng. Kwame Boateng',
                'contact_email' => 'foe@aamusted.edu.gh',
                'is_active' => true
            ],
            [
                'name' => 'Faculty of Built Environment',
                'code' => 'FBE',
                'description' => 'Faculty focusing on architecture, construction and built environment',
                'dean' => 'Prof. Arch. Akosua Mensah',
                'contact_email' => 'fbe@aamusted.edu.gh',
                'is_active' => true
            ],
            [
                'name' => 'Faculty of Applied Arts and Culture',
                'code' => 'FAAC',
                'description' => 'Faculty promoting arts, culture and creative industries',
                'dean' => 'Prof. Dr. Kofi Amponsah',
                'contact_email' => 'faac@aamusted.edu.gh',
                'is_active' => true
            ]
        ];

        foreach ($faculties as $facultyData) {
            $faculty = Faculty::create($facultyData);

            // Create departments for each faculty
            $this->createDepartments($faculty);
        }
    }

    private function createDepartments(Faculty $faculty)
    {
        $departmentsByFaculty = [
            'FAST' => [
                ['name' => 'Computer Science', 'code' => 'CS'],
                ['name' => 'Information Technology', 'code' => 'IT'],
                ['name' => 'Mathematics', 'code' => 'MATH'],
                ['name' => 'Statistics', 'code' => 'STAT'],
                ['name' => 'Applied Physics', 'code' => 'PHYS'],
                ['name' => 'Applied Chemistry', 'code' => 'CHEM'],
                ['name' => 'Environmental Science', 'code' => 'ENVS']
            ],
            'FBMS' => [
                ['name' => 'Accounting', 'code' => 'ACC'],
                ['name' => 'Banking and Finance', 'code' => 'BF'],
                ['name' => 'Marketing', 'code' => 'MKT'],
                ['name' => 'Human Resource Management', 'code' => 'HRM'],
                ['name' => 'Procurement and Supply Chain Management', 'code' => 'PSM'],
                ['name' => 'Entrepreneurship Development', 'code' => 'ED'],
                ['name' => 'Business Administration', 'code' => 'BA']
            ],
            'FOE' => [
                ['name' => 'Civil Engineering', 'code' => 'CE'],
                ['name' => 'Electrical Engineering', 'code' => 'EE'],
                ['name' => 'Mechanical Engineering', 'code' => 'ME'],
                ['name' => 'Chemical Engineering', 'code' => 'CHE'],
                ['name' => 'Agricultural Engineering', 'code' => 'AE'],
                ['name' => 'Computer Engineering', 'code' => 'CPE'],
                ['name' => 'Biomedical Engineering', 'code' => 'BME']
            ],
            'FBE' => [
                ['name' => 'Architecture', 'code' => 'ARCH'],
                ['name' => 'Building Technology', 'code' => 'BT'],
                ['name' => 'Construction Technology and Management', 'code' => 'CTM'],
                ['name' => 'Estate Management', 'code' => 'EM'],
                ['name' => 'Quantity Surveying', 'code' => 'QS'],
                ['name' => 'Land Surveying', 'code' => 'LS']
            ],
            'FAAC' => [
                ['name' => 'Graphic Design', 'code' => 'GD'],
                ['name' => 'Fashion Design and Textiles', 'code' => 'FDT'],
                ['name' => 'Industrial Art', 'code' => 'IA'],
                ['name' => 'Music', 'code' => 'MUS'],
                ['name' => 'Theatre Arts', 'code' => 'TA'],
                ['name' => 'Cultural Studies', 'code' => 'CS'],
                ['name' => 'Media and Communication', 'code' => 'MC']
            ]
        ];

        $departments = $departmentsByFaculty[$faculty->code] ?? [];

        foreach ($departments as $deptData) {
            $department = Department::create([
                'name' => $deptData['name'],
                'code' => $faculty->code . '_' . $deptData['code'],
                'faculty_id' => $faculty->id,
                'description' => 'Department of ' . $deptData['name'],
                'contact_email' => strtolower(str_replace(' ', '', $deptData['name'])) . '@aamusted.edu.gh',
                'is_active' => true
            ]);

            // Create programs for each department
            $this->createPrograms($department);
        }
    }

    private function createPrograms(Department $department)
    {
        $programsByDepartment = [
            'Computer Science' => [
                ['name' => 'BSc Computer Science', 'degree_type' => 'bachelor', 'duration' => 4],
                ['name' => 'HND Computer Science', 'degree_type' => 'diploma', 'duration' => 3],
                ['name' => 'MSc Computer Science', 'degree_type' => 'master', 'duration' => 2]
            ],
            'Information Technology' => [
                ['name' => 'BSc Information Technology', 'degree_type' => 'bachelor', 'duration' => 4],
                ['name' => 'HND Information Technology', 'degree_type' => 'diploma', 'duration' => 3]
            ],
            'Accounting' => [
                ['name' => 'BSc Accounting', 'degree_type' => 'bachelor', 'duration' => 4],
                ['name' => 'HND Accountancy', 'degree_type' => 'diploma', 'duration' => 3],
                ['name' => 'MSc Accounting and Finance', 'degree_type' => 'master', 'duration' => 2]
            ],
            'Civil Engineering' => [
                ['name' => 'BEng Civil Engineering', 'degree_type' => 'bachelor', 'duration' => 4],
                ['name' => 'HND Civil Engineering', 'degree_type' => 'diploma', 'duration' => 3],
                ['name' => 'MEng Civil Engineering', 'degree_type' => 'master', 'duration' => 2]
            ],
            'Architecture' => [
                ['name' => 'BArch Architecture', 'degree_type' => 'bachelor', 'duration' => 5],
                ['name' => 'HND Architecture', 'degree_type' => 'diploma', 'duration' => 3],
                ['name' => 'MArch Architecture', 'degree_type' => 'master', 'duration' => 2]
            ]
        ];

        // Default programs for departments not specifically listed
        $defaultPrograms = [
            ['name' => 'BSc ' . $department->name, 'degree_type' => 'bachelor', 'duration' => 4],
            ['name' => 'HND ' . $department->name, 'degree_type' => 'diploma', 'duration' => 3]
        ];

        $programs = $programsByDepartment[$department->name] ?? $defaultPrograms;

        foreach ($programs as $progData) {
            AcademicProgram::create([
                'name' => $progData['name'],
                'code' => $department->code . '_' . strtoupper(substr($progData['degree_type'], 0, 3)),
                'department_id' => $department->id,
                'degree_type' => $progData['degree_type'],
                'duration_years' => $progData['duration'],
                'description' => 'Program in ' . $department->name,
                'is_active' => true
            ]);
        }
    }
}
