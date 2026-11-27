<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionApplication extends Model
{
    protected $table = 'admission_applications';

    protected $fillable = ['student_name', 'grade_to_join', 'father_name', 'mother_name', 'mother_mobile', 'father_mobile','flag_popup'];

    protected $casts = [];
}
