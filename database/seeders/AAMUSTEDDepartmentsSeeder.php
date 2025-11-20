<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faculty;
use App\Models\Department;

class AAMUSTEDDepartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // KUMASI CAMPUS DEPARTMENTS
        
        // Faculty of Applied Sciences and Mathematics Education (FASME)
        $fasme = Faculty::where('code', 'FASME')->first();
        if ($fasme) {
            $fasmeDepartments = [
                [
                    'name' => 'Department of Information Technology Education',
                    'code' => 'DITE',
                    'faculty_id' => $fasme->id,
                    'description' => 'The Department of Information Technology Education trains competent IT professionals and educators.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Mathematics Education',
                    'code' => 'DME',
                    'faculty_id' => $fasme->id,
                    'description' => 'The Department of Mathematics Education provides quality training in mathematics education.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($fasmeDepartments);
        }

        // Faculty of Business Education (FBE)
        $fbe = Faculty::where('code', 'FBE')->first();
        if ($fbe) {
            $fbeDepartments = [
                [
                    'name' => 'Department of Accounting Education',
                    'code' => 'DAE',
                    'faculty_id' => $fbe->id,
                    'description' => 'The Department of Accounting Education trains professional accountants and accounting educators.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Management Studies Education',
                    'code' => 'DMSE',
                    'faculty_id' => $fbe->id,
                    'description' => 'The Department of Management Studies Education offers programs in business management and entrepreneurship.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($fbeDepartments);
        }

        // Faculty of Technical Education (FTE)
        $fte = Faculty::where('code', 'FTE')->first();
        if ($fte) {
            $fteDepartments = [
                [
                    'name' => 'Department of Construction Technology and Management Education',
                    'code' => 'DCTME',
                    'faculty_id' => $fte->id,
                    'description' => 'The Department of Construction Technology and Management Education trains professionals in building and construction management.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Wood Science and Technology Education',
                    'code' => 'DWSTE',
                    'faculty_id' => $fte->id,
                    'description' => 'The Department of Wood Science and Technology Education provides training in wood technology and furniture design.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($fteDepartments);
        }

        // Faculty of Engineering and Technology (FET)
        $fet = Faculty::where('code', 'FET')->first();
        if ($fet) {
            $fetDepartments = [
                [
                    'name' => 'Department of Mechanical and Automotive Engineering',
                    'code' => 'DMAE',
                    'faculty_id' => $fet->id,
                    'description' => 'The Department of Mechanical and Automotive Engineering offers professional engineering programs in mechanical and automotive systems.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Electrical and Electronics Engineering',
                    'code' => 'DEEE',
                    'faculty_id' => $fet->id,
                    'description' => 'The Department of Electrical and Electronics Engineering trains professional engineers in electrical and electronic systems.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Civil Engineering',
                    'code' => 'DCE',
                    'faculty_id' => $fet->id,
                    'description' => 'The Department of Civil Engineering offers professional civil engineering programs.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($fetDepartments);
        }

        // Faculty of Education and Communication Sciences (FECS)
        $fecs = Faculty::where('code', 'FECS')->first();
        if ($fecs) {
            $fecsDepartments = [
                [
                    'name' => 'Department of Languages Education',
                    'code' => 'DLE',
                    'faculty_id' => $fecs->id,
                    'description' => 'The Department of Languages Education trains teachers in English, French, and other languages.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Communication and Media Studies',
                    'code' => 'DCMS',
                    'faculty_id' => $fecs->id,
                    'description' => 'The Department of Communication and Media Studies offers programs in communication and journalism.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Educational Foundations',
                    'code' => 'DEF',
                    'faculty_id' => $fecs->id,
                    'description' => 'The Department of Educational Foundations focuses on educational psychology and pedagogy.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($fecsDepartments);
        }

        // Faculty of Vocational Education (FVE)
        $fve = Faculty::where('code', 'FVE')->first();
        if ($fve) {
            $fveDepartments = [
                [
                    'name' => 'Department of Catering and Hospitality Education',
                    'code' => 'DCHE',
                    'faculty_id' => $fve->id,
                    'description' => 'The Department of Catering and Hospitality Education trains professionals in hospitality management.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Fashion Design and Textiles Education',
                    'code' => 'DFDTE',
                    'faculty_id' => $fve->id,
                    'description' => 'The Department of Fashion Design and Textiles Education offers programs in fashion and textile design.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($fveDepartments);
        }

        // MAMPONG CAMPUS DEPARTMENTS
        
        // Faculty of Agriculture Education (FAE)
        $fae = Faculty::where('code', 'FAE')->first();
        if ($fae) {
            $faeDepartments = [
                [
                    'name' => 'Department of Agricultural Engineering',
                    'code' => 'DAE-AGR',
                    'faculty_id' => $fae->id,
                    'description' => 'The Department of Agricultural Engineering trains students in agricultural technology and mechanization.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Crop and Soil Sciences Education',
                    'code' => 'DCSSE',
                    'faculty_id' => $fae->id,
                    'description' => 'The Department of Crop and Soil Sciences Education focuses on crop production and soil management.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Animal Science Education',
                    'code' => 'DASE',
                    'faculty_id' => $fae->id,
                    'description' => 'The Department of Animal Science Education trains students in animal husbandry and production.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($faeDepartments);
        }

        // Faculty of Science Education (FSE)
        $fse = Faculty::where('code', 'FSE')->first();
        if ($fse) {
            $fseDepartments = [
                [
                    'name' => 'Department of Science Education',
                    'code' => 'DSE',
                    'faculty_id' => $fse->id,
                    'description' => 'The Department of Science Education trains science teachers for all levels of education.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Physics Education',
                    'code' => 'DPE',
                    'faculty_id' => $fse->id,
                    'description' => 'The Department of Physics Education offers programs in physics and physics education.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Chemistry Education',
                    'code' => 'DCE',
                    'faculty_id' => $fse->id,
                    'description' => 'The Department of Chemistry Education provides training in chemistry and chemistry education.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Biology Education',
                    'code' => 'DBE',
                    'faculty_id' => $fse->id,
                    'description' => 'The Department of Biology Education trains biology teachers and researchers.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($fseDepartments);
        }

        // Faculty of Environment And Health Education (FEHE)
        $fehe = Faculty::where('code', 'FEHE')->first();
        if ($fehe) {
            $feheDepartments = [
                [
                    'name' => 'Department of Environmental Health and Sanitation Education',
                    'code' => 'DEHSE',
                    'faculty_id' => $fehe->id,
                    'description' => 'The Department of Environmental Health and Sanitation Education focuses on environmental health and safety.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Health, Physical Education and Recreation',
                    'code' => 'DHPER',
                    'faculty_id' => $fehe->id,
                    'description' => 'The Department of Health, Physical Education and Recreation trains health and physical education teachers.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($feheDepartments);
        }

        // Faculty of Education and General Studies (FEGS)
        $fegs = Faculty::where('code', 'FEGS')->first();
        if ($fegs) {
            $fegsDepartments = [
                [
                    'name' => 'Department of Social Studies Education',
                    'code' => 'DSSE',
                    'faculty_id' => $fegs->id,
                    'description' => 'The Department of Social Studies Education trains teachers in social studies and humanities.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of General Studies',
                    'code' => 'DGS',
                    'faculty_id' => $fegs->id,
                    'description' => 'The Department of General Studies offers general education courses across disciplines.',
                    'is_active' => true,
                ],
                [
                    'name' => 'Department of Religious Studies',
                    'code' => 'DRS',
                    'faculty_id' => $fegs->id,
                    'description' => 'The Department of Religious Studies provides education in religious and moral studies.',
                    'is_active' => true,
                ],
            ];
            $this->seedDepartments($fegsDepartments);
        }

        $this->command->info('AAMUSTED Departments seeded successfully!');
        $this->command->info('Total departments seeded: ' . Department::count());
    }

    private function seedDepartments(array $departments)
    {
        foreach ($departments as $department) {
            // Check if department exists (including soft deleted)
            $existing = Department::withTrashed()->where('code', $department['code'])->first();
            
            if ($existing) {
                // Restore if soft deleted and update
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update($department);
            } else {
                // Create new department
                Department::create($department);
            }
        }
    }
}
