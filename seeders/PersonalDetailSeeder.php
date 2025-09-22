<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PersonalDetail;

class PersonalDetailSeeder extends Seeder
{
    public function run(): void
    {
        PersonalDetail::create([
            'name'        => 'Nikesh Kumar',
            'role'        => '3D Artist',
            'location'    => 'Chennai, India',
            'phone'       => '+91 7305212512',
            'email'       => 'nikeshkumar23071999@gmail.com',
            'dob'         => '1999-07-23',
            'nationality' => 'Indian',
            'languages'   => 'Tamil, English',
        ]);
    }
}
