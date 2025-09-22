<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Education;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        Education::create([
            'degree'      => 'B.E (Mechanical)',
            'institution' => 'GKM College of Engineering & Technology',
            'location'    => 'Chennai',
            'year'        => 2021,
        ]);

        Education::create([
            'degree'      => 'HSC',
            'institution' => 'Kumaran Asan Higher Sec School',
            'location'    => 'Chennai',
            'year'        => 2017,
        ]);
    }
}
