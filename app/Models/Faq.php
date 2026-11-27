<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    /** FAQ categories (same order as on the website FAQ page). */
    public const CATEGORIES = ['About Avenir', 'Admissions', 'Fees and Transport'];

    protected $fillable = ['category', 'question', 'answer', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('status', true)->orderBy('sort_order');
    }
}
