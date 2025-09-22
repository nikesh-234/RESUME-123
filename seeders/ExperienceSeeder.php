<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Experience;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        Experience::create([
            'company'        => 'Zealous Services',
            'role'           => '3D Artist',
            'start_date'     => '2024-01-01',
            'end_date'       => '2025-02-01',
            'responsibilities' => 'Created high-quality 3D models for Characters,environments,
                                   And props,ensuring accuracy and creativity aligned
                                   With project requirements.'

                                 .'Developed realistic textures using photoshop,Substance painter,
                                And other tools to enhance the visual appeal of 3D models.'

                                .'Worked with low-poly and high-poly models,optimizing assets for real-time
                                rendering while maintaining quality'

        ]);

        Experience::create([
            'company'        => 'Lucas TVS',
            'role'           => 'Quality Department',
            'start_date'     => '2022-07-01',
            'end_date'       => '2024-12-01',
            'responsibilities' => 'Verifying incoming materials. Updating machine error and faults. Updating weekly machine uptime. Presenting machine performance.',
        ]);
    }
}
