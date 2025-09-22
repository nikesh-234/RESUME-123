<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PersonalDetailSeeder::class,
            ExperienceSeeder::class,
            EducationSeeder::class,
            CourseSeeder::class,
            SkillSeeder::class,
            SoftwareSkillSeeder::class,
        ]);
    }
}
