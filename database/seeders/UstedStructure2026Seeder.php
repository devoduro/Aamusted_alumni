<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Brings faculties and departments in line with https://usted.edu.gh/departments/ (24 departments, checked 2026-12-03).
 * Safe to re-run. Nothing is deleted: entries the website no longer lists are only deactivated, so old records keep working.
 * Programmes are not touched here: the undergraduate list is only published as a PDF.
 */
class UstedStructure2026Seeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Faculty names as the website writes them; the four old ones the website no longer lists are deactivated.
            Faculty::where('code', 'FAE')->update(['name' => 'Faculty of Agricultural Education']);
            Faculty::where('code', 'FEHE')->update(['name' => 'Faculty of Environment and Health Education']);
            Faculty::whereIn('code', ['FAST', 'FBMS', 'FOE', 'FAAC'])->update(['is_active' => false]);

            // code => [faculty code, department name]. An existing code is renamed/moved; a new code is created.
            $keep = [
                'DITE' => ['FASME', 'Department of Information Technology Education'],
                'DME' => ['FASME', 'Department of Mathematics Education'],
                'DAE' => ['FBE', 'Department of Accounting Studies'],
                'DMSE' => ['FBE', 'Department of Management Studies'],
                'DCTME' => ['FTE', 'Department of Construction Technology and Management Education'],
                'DWSTE' => ['FTE', 'Department of Wood Science and Technology Education'],
                'DACE' => ['FTE', 'Department of Architecture and Civil Engineering'],
                'DMAE' => ['FTE', 'Department of Automotive and Mechanical Technology Education'],
                'DEEE' => ['FTE', 'Department of Electrical and Electronics Technology Education'],
                'DCHE' => ['FVE', 'Department of Catering and Hospitality Education'],
                'DFDTE' => ['FVE', 'Department of Fashion and Textiles Design Education'],
                'DLE' => ['FECS', 'Department of Languages Education'],
                'DIS' => ['FECS', 'Department of Interdisciplinary Studies'],
                'DCSSE' => ['FAE', 'Department of Crop and Soil Science Education'],
                'DASE' => ['FAE', 'Department of Animal Science Education'],
                'DAEEE' => ['FAE', 'Department of Agricultural Economics and Extension Education'],
                'DAE-AGR' => ['FAE', 'Department of Agricultural Engineering and Mechanisation Education'],
                'DSE' => ['FSE', 'Department of Integrated Science Education'],
                'DBE' => ['FSE', 'Department of Biological Science Education'],
                'DCE' => ['FSE', 'Department of Chemistry Education'],
                'DEHSE' => ['FEHE', 'Department of Environmental Health and Sanitation Education'],
                'DPHE' => ['FEHE', 'Department of Public Health Education'],
                'DEL' => ['FEGS', 'Department of Educational Leadership'],
                'DES' => ['FEGS', 'Department of Educational Studies'],
            ];
            $faculty = Faculty::pluck('id', 'code');

            foreach ($keep as $code => [$fCode, $name]) {
                $dept = Department::withTrashed()->where('code', $code)->first() ?? new Department(['code' => $code]);
                $dept->fill(['name' => $name, 'faculty_id' => $faculty[$fCode], 'is_active' => true])->save();
                if ($dept->trashed()) {
                    $dept->restore();
                }
            }

            // Not on the website's list any more.
            Department::whereNotIn('code', array_keys($keep))->update(['is_active' => false]);
        });
    }
}
