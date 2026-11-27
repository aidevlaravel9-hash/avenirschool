<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Schedule a Visit form */
class VisitRequest extends Model
{
    protected $fillable = ['student_name', 'grade_to_join', 'mother_name', 'mother_mobile', 'father_name', 'father_mobile'];
}
