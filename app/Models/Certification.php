<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    protected $fillable = [
        'title',
        'description',
        'issuer',
        'issue_date',
        'expiry_date',
        'certificate_number',
        'image_path',
        'verification_url',
        'status',
        'sort_order'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'status' => 'boolean'
    ];

    // Scope for active certifications
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    // Scope for ordered certifications
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }
}
