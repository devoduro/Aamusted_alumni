<?php

namespace Database\Seeders;

use App\Models\Hall;
use Illuminate\Database\Seeder;

/**
 * Halls of residence on the AAMUSTED (USTED) Kumasi main campus, as named on usted.edu.gh.
 * Only halls confirmed there are listed. Add the others in the Halls screen (or here) with their details.
 * Gender, capacity and hall masters are left at their defaults because the site does not publish them.
 * Safe to re-run: it also retires the placeholder halls an earlier version of this seeder created.
 */
class HallSeeder extends Seeder
{
    private const PLACEHOLDERS = [
        'Unity Hall', 'Excellence Hall', 'Grace Hall', 'Wisdom Hall', 'Innovation Hall',
        'Sunrise Hostel', 'Moonlight Hostel', 'Victory Hostel',
    ];

    public function run(): void
    {
        Hall::whereIn('name', self::PLACEHOLDERS)->delete();   // soft delete; no member uses them

        foreach (['Opoku Ware II Hall', 'Atwima Hall', 'Autonomy Hall'] as $name) {
            $hall = Hall::withTrashed()->firstOrNew(['name' => $name]);
            $hall->fill(['type' => 'hall', 'location' => 'Kumasi Campus', 'is_active' => true])->save();
            $hall->trashed() && $hall->restore();
        }
    }
}
