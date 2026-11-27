<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CbseDisclosure extends Model
{
    protected $table = 'cbse_disclosures';

    /** The three categories. General Information uses "detail", the other two use "file". */
    public const GENERAL   = 'General Information';
    public const DOCUMENTS = 'Documents and Information';
    public const RESULTS   = 'Result and Academics';

    public const CATEGORIES = [self::GENERAL, self::DOCUMENTS, self::RESULTS];

    protected $fillable = ['category', 'information', 'detail', 'file', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean', 'sort_order' => 'integer'];

    public function scopeActive($query)
    {
        return $query->where('status', true)->orderBy('sort_order')->orderBy('id');
    }

    public function usesFile(): bool
    {
        return $this->category !== self::GENERAL;
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file ? asset('uploads/' . $this->file) : null;
    }
}
