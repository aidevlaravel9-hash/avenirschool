<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionInquiry extends Model
{
    protected $table = 'admission_inquiries';

    protected $fillable = ['parent_name', 'email', 'phone', 'secondary_contact', 'child_name', 'grade_apply', 'message'];

    protected $casts = [];
}
