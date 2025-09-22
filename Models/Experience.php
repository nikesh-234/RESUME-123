<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = ['personal_detail_id', 'company', 'role', 'start_date', 'end_date', 'responsibilities'];
}
