<?php

namespace Database\Seeders;

use App\Models\SoftwareSkills;
use Illuminate\Database\Seeder;
use App\Models\SoftwareSkill;

class SoftwareSkillSeeder extends Seeder
{
    public function run(): void
    {
        SoftwareSkills::insert([
            [
                'name' => 'Blender',
                'description' => 'Blender is a open source 3D Computer graphics
                software tool set that runs on Windows macOS,BSD Haiku,IRIX and Linux.
                It is used for creating animated films visual effects,art 3D-Printed
                models,motion,graphics interactive 3D applications,and virtual reality.It is also
                used in creating video games.',
                'created_at' => now(),
                'updated_at' => now(),  
            ],
            [
                'name' => 'ZBRUSH',
                'description' => 'ZBrush is a digital sculpting and painting software used
                to create highly detailed 3D models,often used in the entertainment
                industry for character,creature,and environment creation
                Its known for its intutive brush system and ability to model
                like sculpting with clay.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Substances Painter',
                'description' => 'Substance painter is a 3D painting and texturing software
                that allows users to directly paint and apply materials to 3D models in real-time
                Its known for its non-destructive,layer-based workflow,which allows
                for flexible and intutive texturing.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Photoshop',
                'description' => 'Adobe Photoshop is a p software application primarily used 
                for image editing,photo retouching,and graphic design.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
