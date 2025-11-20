<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\AcademicProgram;

class AAMUSTEDAcademicProgramsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // KUMASI CAMPUS PROGRAMS
        
        // Department of Information Technology Education (DITE)
        $dite = Department::where('code', 'DITE')->first();
        if ($dite) {
            $ditePrograms = [
                // Undergraduate
                ['name' => 'BSc Information Technology Education', 'code' => 'ITE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Information Technology', 'code' => 'IT-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Diploma in Information Technology', 'code' => 'IT-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                // Postgraduate
                ['name' => 'MPhil Information Technology', 'code' => 'IT-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MSc Information Technology Education', 'code' => 'ITE-MSC', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dite->id, $ditePrograms);
        }

        // Department of Mathematics Education (DME)
        $dme = Department::where('code', 'DME')->first();
        if ($dme) {
            $dmePrograms = [
                // Undergraduate
                ['name' => 'BSc Mathematics Education', 'code' => 'MATHE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Mathematics Education', 'code' => 'MATHE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dme->id, $dmePrograms);
        }

        // Department of Accounting Education (DAE)
        $dae = Department::where('code', 'DAE')->first();
        if ($dae) {
            $daePrograms = [
                // Undergraduate
                ['name' => 'BSc Accounting Education', 'code' => 'ACCE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Accounting Education', 'code' => 'ACCE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dae->id, $daePrograms);
        }

        // Department of Management Studies Education (DMSE)
        $dmse = Department::where('code', 'DMSE')->first();
        if ($dmse) {
            $dmsePrograms = [
                // Undergraduate
                ['name' => 'BSc Management Studies Education', 'code' => 'MGMT-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Entrepreneurship Education', 'code' => 'ENTR-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Management Studies Education', 'code' => 'MGMT-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dmse->id, $dmsePrograms);
        }

        // Department of Construction Technology and Management Education (DCTME)
        $dctme = Department::where('code', 'DCTME')->first();
        if ($dctme) {
            $dctmePrograms = [
                // Undergraduate
                ['name' => 'BSc Construction Technology and Management Education', 'code' => 'CTM-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Diploma in Construction Technology', 'code' => 'CT-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                // Postgraduate
                ['name' => 'MPhil Construction Technology Education', 'code' => 'CTE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dctme->id, $dctmePrograms);
        }

        // Department of Wood Science and Technology Education (DWSTE)
        $dwste = Department::where('code', 'DWSTE')->first();
        if ($dwste) {
            $dwstePrograms = [
                // Undergraduate
                ['name' => 'BSc Wood Science and Technology Education', 'code' => 'WST-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Diploma in Wood Technology', 'code' => 'WT-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                // Postgraduate
                ['name' => 'MPhil Wood Science and Technology', 'code' => 'WST-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dwste->id, $dwstePrograms);
        }

        // Department of Mechanical and Automotive Engineering (DMAE)
        $dmae = Department::where('code', 'DMAE')->first();
        if ($dmae) {
            $dmaePrograms = [
                // Undergraduate
                ['name' => 'BSc Mechanical Engineering Technology Education', 'code' => 'METE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Automotive Engineering Technology Education', 'code' => 'AETE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Welding and Fabrication Technology Education', 'code' => 'WFTE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Diploma in Mechanical Technology', 'code' => 'MT-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                ['name' => 'Diploma in Automotive Technology', 'code' => 'AT-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                ['name' => 'Diploma in Welding and Fabrication Technology', 'code' => 'WFT-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                // Postgraduate
                ['name' => 'MPhil Mechanical Engineering Technology', 'code' => 'MET-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MPhil Automotive Engineering Technology', 'code' => 'AET-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MTech Mechanical Engineering', 'code' => 'ME-MTECH', 'degree_type' => 'Master', 'duration_years' => 1],
                ['name' => 'MTech Automotive Engineering', 'code' => 'AE-MTECH', 'degree_type' => 'Master', 'duration_years' => 1],
            ];
            $this->seedPrograms($dmae->id, $dmaePrograms);
        }

        // Department of Electrical and Electronics Engineering (DEEE)
        $deee = Department::where('code', 'DEEE')->first();
        if ($deee) {
            $deeePrograms = [
                // Undergraduate
                ['name' => 'BSc Electrical and Electronics Engineering with Education', 'code' => 'EEEE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Electrical and Electronics Engineering', 'code' => 'EEE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Renewable Energy Engineering', 'code' => 'REE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Biomedical Equipment Engineering', 'code' => 'BEE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Diploma in Electrical and Electronics Engineering', 'code' => 'EEE-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                ['name' => 'Diploma in Renewable Energy Engineering', 'code' => 'REE-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                // Postgraduate
                ['name' => 'MPhil Power Systems Engineering', 'code' => 'PSE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MTech Electrical and Electronics Engineering', 'code' => 'EEE-MTECH', 'degree_type' => 'Master', 'duration_years' => 1],
            ];
            $this->seedPrograms($deee->id, $deeePrograms);
        }

        // Department of Civil Engineering (DCE)
        $dce = Department::where('code', 'DCE')->first();
        if ($dce) {
            $dcePrograms = [
                // Undergraduate
                ['name' => 'BSc Civil Engineering', 'code' => 'CE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Civil Engineering', 'code' => 'CE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dce->id, $dcePrograms);
        }

        // Department of Languages Education (DLE)
        $dle = Department::where('code', 'DLE')->first();
        if ($dle) {
            $dlePrograms = [
                // Undergraduate
                ['name' => 'BA English Language Education', 'code' => 'ENGL-BA', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BA French Education', 'code' => 'FREN-BA', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BA Ghanaian Languages Education', 'code' => 'GHL-BA', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil English Language Education', 'code' => 'ENGL-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dle->id, $dlePrograms);
        }

        // Department of Communication and Media Studies (DCMS)
        $dcms = Department::where('code', 'DCMS')->first();
        if ($dcms) {
            $dcmsPrograms = [
                // Undergraduate
                ['name' => 'BA Communication Studies', 'code' => 'COMM-BA', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BA Media Studies', 'code' => 'MEDIA-BA', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Communication Studies', 'code' => 'COMM-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dcms->id, $dcmsPrograms);
        }

        // Department of Educational Foundations (DEF)
        $def = Department::where('code', 'DEF')->first();
        if ($def) {
            $defPrograms = [
                // Undergraduate
                ['name' => 'BEd Educational Psychology', 'code' => 'EDPSY-BED', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BEd Educational Administration', 'code' => 'EDADM-BED', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Educational Psychology', 'code' => 'EDPSY-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MPhil Educational Administration', 'code' => 'EDADM-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($def->id, $defPrograms);
        }

        // Department of Catering and Hospitality Education (DCHE)
        $dche = Department::where('code', 'DCHE')->first();
        if ($dche) {
            $dchePrograms = [
                // Undergraduate
                ['name' => 'BSc Catering and Hospitality Education', 'code' => 'CHE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Diploma in Catering and Hospitality', 'code' => 'CH-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                // Postgraduate
                ['name' => 'MPhil Catering and Hospitality', 'code' => 'CH-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MTech Catering and Hospitality', 'code' => 'CH-MTECH', 'degree_type' => 'Master', 'duration_years' => 1],
            ];
            $this->seedPrograms($dche->id, $dchePrograms);
        }

        // Department of Fashion Design and Textiles Education (DFDTE)
        $dfdte = Department::where('code', 'DFDTE')->first();
        if ($dfdte) {
            $dfdtePrograms = [
                // Undergraduate
                ['name' => 'BSc Fashion Design and Textiles Education', 'code' => 'FDTE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Diploma in Fashion Design and Textiles', 'code' => 'FDT-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                // Postgraduate
                ['name' => 'MPhil Fashion Design and Textiles', 'code' => 'FDT-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MTech Fashion Design and Textiles', 'code' => 'FDT-MTECH', 'degree_type' => 'Master', 'duration_years' => 1],
            ];
            $this->seedPrograms($dfdte->id, $dfdtePrograms);
        }

        // MAMPONG CAMPUS PROGRAMS

        // Department of Agricultural Engineering (DAE-AGR)
        $daeAgr = Department::where('code', 'DAE-AGR')->first();
        if ($daeAgr) {
            $daeAgrPrograms = [
                // Undergraduate
                ['name' => 'BSc Agricultural Engineering Education', 'code' => 'AGRE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Agribusiness Management and Entrepreneurship Education', 'code' => 'ABME-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Agricultural Engineering', 'code' => 'AGRE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($daeAgr->id, $daeAgrPrograms);
        }

        // Department of Crop and Soil Sciences Education (DCSSE)
        $dcsse = Department::where('code', 'DCSSE')->first();
        if ($dcsse) {
            $dcssePrograms = [
                // Undergraduate
                ['name' => 'BSc Agricultural Science Education', 'code' => 'AGSC-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Natural Resource Management and Education', 'code' => 'NRME-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Crop Science Education', 'code' => 'CRSC-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MPhil Soil Science', 'code' => 'SOSC-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MEd Agriculture Education (Crop Science Option)', 'code' => 'AGRE-CS-MED', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MEd Agriculture Education (Soil Science Option)', 'code' => 'AGRE-SS-MED', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'PhD Crop Science', 'code' => 'CRSC-PHD', 'degree_type' => 'PhD', 'duration_years' => 4],
                ['name' => 'PhD Soil Science', 'code' => 'SOSC-PHD', 'degree_type' => 'PhD', 'duration_years' => 4],
            ];
            $this->seedPrograms($dcsse->id, $dcssePrograms);
        }

        // Department of Animal Science Education (DASE)
        $dase = Department::where('code', 'DASE')->first();
        if ($dase) {
            $dasePrograms = [
                // Undergraduate
                ['name' => 'BSc Animal Science Education', 'code' => 'ANSC-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Animal Science', 'code' => 'ANSC-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MEd Agriculture Education (Animal Science Option)', 'code' => 'AGRE-AS-MED', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'PhD Animal Science', 'code' => 'ANSC-PHD', 'degree_type' => 'PhD', 'duration_years' => 4],
            ];
            $this->seedPrograms($dase->id, $dasePrograms);
        }

        // Department of Science Education (DSE)
        $dse = Department::where('code', 'DSE')->first();
        if ($dse) {
            $dsePrograms = [
                // Undergraduate
                ['name' => 'BSc Integrated Science Education', 'code' => 'ISE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Science Education', 'code' => 'SCE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MEd Science Education', 'code' => 'SCE-MED', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dse->id, $dsePrograms);
        }

        // Department of Physics Education (DPE)
        $dpe = Department::where('code', 'DPE')->first();
        if ($dpe) {
            $dpePrograms = [
                // Undergraduate
                ['name' => 'BSc Physics Education', 'code' => 'PHYS-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Physics Education', 'code' => 'PHYS-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dpe->id, $dpePrograms);
        }

        // Department of Chemistry Education (DCE - Chemistry)
        $dceChemistry = Department::where('code', 'DCE')->where('name', 'LIKE', '%Chemistry%')->first();
        if ($dceChemistry) {
            $dceChemistryPrograms = [
                // Undergraduate
                ['name' => 'BSc Chemistry Education', 'code' => 'CHEM-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Chemistry', 'code' => 'CHEM-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MPhil Chemistry Education', 'code' => 'CHEME-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dceChemistry->id, $dceChemistryPrograms);
        }

        // Department of Biology Education (DBE)
        $dbe = Department::where('code', 'DBE')->first();
        if ($dbe) {
            $dbePrograms = [
                // Undergraduate
                ['name' => 'BSc Biological Sciences Education', 'code' => 'BIOL-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Biology', 'code' => 'BIOL-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
                ['name' => 'MPhil Biology Education', 'code' => 'BIOLE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dbe->id, $dbePrograms);
        }

        // Department of Environmental Health and Sanitation Education (DEHSE)
        $dehse = Department::where('code', 'DEHSE')->first();
        if ($dehse) {
            $dehsePrograms = [
                // Undergraduate
                ['name' => 'BSc Environmental Health and Sanitation Education', 'code' => 'EHSE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Post-Diploma BSc Environmental Health and Sanitation Education', 'code' => 'EHSE-POSTDIP', 'degree_type' => 'Bachelor', 'duration_years' => 2],
                ['name' => 'Diploma in Environmental Health and Sanitation Education', 'code' => 'EHSE-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
                // Postgraduate
                ['name' => 'MPhil Environmental and Occupational Health', 'code' => 'EOH-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dehse->id, $dehsePrograms);
        }

        // Department of Health, Physical Education and Recreation (DHPER)
        $dhper = Department::where('code', 'DHPER')->first();
        if ($dhper) {
            $dhperPrograms = [
                // Undergraduate
                ['name' => 'BSc Public Health Education', 'code' => 'PHE-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BSc Physical Education and Sports', 'code' => 'PES-BSC', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Health Education', 'code' => 'HE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dhper->id, $dhperPrograms);
        }

        // Department of Social Studies Education (DSSE)
        $dsse = Department::where('code', 'DSSE')->first();
        if ($dsse) {
            $dssePrograms = [
                // Undergraduate
                ['name' => 'BA Social Studies Education', 'code' => 'SSE-BA', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BA History Education', 'code' => 'HIST-BA', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BA Geography Education', 'code' => 'GEO-BA', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Social Studies Education', 'code' => 'SSE-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($dsse->id, $dssePrograms);
        }

        // Department of General Studies (DGS)
        $dgs = Department::where('code', 'DGS')->first();
        if ($dgs) {
            $dgsPrograms = [
                // Undergraduate
                ['name' => 'BEd Early Grade Education (Early Childhood)', 'code' => 'EGE-EC-BED', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BEd Upper Primary Education', 'code' => 'UPE-BED', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'BEd Junior High Education', 'code' => 'JHE-BED', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Diploma in Education', 'code' => 'ED-DIP', 'degree_type' => 'Diploma', 'duration_years' => 2],
            ];
            $this->seedPrograms($dgs->id, $dgsPrograms);
        }

        // Department of Religious Studies (DRS)
        $drs = Department::where('code', 'DRS')->first();
        if ($drs) {
            $drsPrograms = [
                // Undergraduate
                ['name' => 'BA Religious Studies Education', 'code' => 'RSE-BA', 'degree_type' => 'Bachelor', 'duration_years' => 4],
                // Postgraduate
                ['name' => 'MPhil Religious Studies', 'code' => 'RS-MPHIL', 'degree_type' => 'Master', 'duration_years' => 2],
            ];
            $this->seedPrograms($drs->id, $drsPrograms);
        }

        $this->command->info('AAMUSTED Academic Programs seeded successfully!');
        $this->command->info('Total programs seeded: ' . AcademicProgram::count());
    }

    private function seedPrograms($departmentId, array $programs)
    {
        foreach ($programs as $programData) {
            $programData['department_id'] = $departmentId;
            $programData['is_active'] = true;
            $programData['description'] = 'This program is offered by ' . Department::find($departmentId)->name . ' at AAMUSTED.';

            // Check if program exists (including soft deleted)
            $existing = AcademicProgram::withTrashed()->where('code', $programData['code'])->first();
            
            if ($existing) {
                // Restore if soft deleted and update
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update($programData);
            } else {
                // Create new program
                AcademicProgram::create($programData);
            }
        }
    }
}
