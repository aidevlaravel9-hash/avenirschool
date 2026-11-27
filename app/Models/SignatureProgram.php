<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SignatureProgram extends Model
{
    protected $table = 'signature_programs';

    protected $fillable = ['title', 'subtitle', 'description', 'image', 'show_home', 'sort_order', 'status'];

    protected $casts = ['show_home' => 'boolean', 'status' => 'boolean', 'sort_order' => 'integer'];

    /** Only records switched on in admin, in display order. */
    public function scopeActive($query)
    {
        return $query->where('status', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('uploads/' . $this->image) : null;
    }
}
