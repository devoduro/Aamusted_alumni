<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

/** Programmes carried out by the AAMUSTED/USTED Alumni Association (from usted.edu.gh news). */
class AlumniProgrammesSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Second National Congress: Addressing Unemployment in Ghana', 'conference', '2025-03-29 09:00', 'AAMUSTED Kumasi Campus', 'events/news-17377.jpg',
                'Over 150 alumni met under the theme "Addressing Unemployment in Ghana: The Role of the AAMUSTED Alumni". The Congress also elected new executives, led by Prof. Humphrey Danso as President.'],
            ['Brilliant but Needy Students Fund Drive', 'fundraising', '2023-12-15 10:00', 'AAMUSTED Alumni Association', 'events/news-13958.jpg',
                'A fundraising drive to support brilliant but needy students of the University through the Alumni Association\'s Brilliant but Needy Fund.'],
            ['Alumni Courtesy Call on the Vice-Chancellor', 'meeting', '2023-11-09 10:00', 'Office of the Vice-Chancellor, AAMUSTED', 'events/news-13772.jpg',
                'Association leaders, led by Vice-President Mrs. Milicent Pimpong, congratulated Prof. Frederick Kwaku Sarfo on his investiture as the foundation Vice-Chancellor.'],
            ['Support for the First Congregation and Investiture', 'outreach', '2023-05-26 09:00', 'AAMUSTED Kumasi Campus', 'events/news-11711.jpg',
                'The Alumni Association donated packs of bottled water to support the University\'s First Congregation and the investiture of the first Vice-Chancellor.'],
            ['Alumni Visit and Donation to Teams Ahead of GUSA Games', 'social', '2022-11-01 15:00', 'AAMUSTED Sports Teams\' Camp', 'events/news-7907.jpg',
                'Alumni visited the University\'s sports teams to inspire them before the 2022 GUSA Games at KNUST and presented packs of bottled water.'],
            ['Alumni Leadership Handing-Over and Outreach to the University', 'meeting', '2022-07-19 10:00', 'AAMUSTED Kumasi Campus', 'events/news-5292.jpg',
                'New Alumni Association leaders took over at a handing-over ceremony and began visiting University management to build foundations that support the University.'],
        ];

        foreach ($rows as [$title, $type, $start, $loc, $img, $desc]) {
            Event::updateOrCreate(['title' => $title], [
                'description' => $desc, 'event_type' => $type, 'start_datetime' => $start,
                'end_datetime' => date('Y-m-d H:i', strtotime($start) + 4 * 3600),
                'is_all_day' => false, 'location' => $loc, 'status' => 'published',
                'image_path' => $img, 'requires_registration' => false,
            ]);
        }
    }
}
