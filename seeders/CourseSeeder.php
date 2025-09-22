<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Courses;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Courses::create([
            'name' => 'Cuben Square - Red Hat Linux System Administration',
        ]);
    }
}
