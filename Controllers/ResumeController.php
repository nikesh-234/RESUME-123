<?php

namespace App\Http\Controllers;

use App\Models\PersonalDetail;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Courses;
use App\Models\Skill;
use App\Models\SoftwareSkills;

class ResumeController extends Controller
{
    public function index()
    {
        
        $personal = PersonalDetail::query()
            ->select('name','role','location','phone','email','dob','nationality','languages')
            ->first();

         $experiences = Experience::query()
         ->select('company','role','start_date','end_date','responsibilities') 
         ->orderBy('start_date', 'desc')
         ->get();


        $education = Education::query()
            ->select('degree','institution','location','year')
            ->orderBy('year', 'desc')
            ->get();

        
        $courses = Courses::query()
            ->select('name')
            ->get();

    
        $skills = Skill::query()
            ->select('name')
            ->get();

    
        $softwareSkills = SoftwareSkills::query()
            ->select('name','description')
            ->get();

        return view('resume.index', [
            'personal'       => $personal,
            'experiences'    => $experiences,
            'education'      => $education,
            'courses'        => $courses,
            'skills'         => $skills,
            'softwareSkills' => $softwareSkills,
        ]);
    }
}
