<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoftwareSkills extends Model
{
    use HasFactory;

    protected $fillable = ['personal_detail_id', 'name', 'description'];
}