<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Career page applications. CV files are private: storage/app/private/career-cv */
class CareerApplication extends Model
{
    public const TYPES = ['teaching' => 'Teaching', 'non_teaching' => 'Non-Teaching'];

    protected $fillable = [
        'application_type', 'full_name', 'email', 'mobile', 'current_city',
        'preferred_grades', 'specialisations', 'other_specialisation',
        'preferred_department', 'other_department', 'preferred_role',
        'qualifications', 'experience', 'recent_organisation', 'cv', 'cv_original_name',
    ];

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->application_type] ?? $this->application_type;
    }
}
