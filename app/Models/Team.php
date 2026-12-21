<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Team extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'position',
        'department',
        'bio',
        'short_bio',
        'email',
        'phone',
        'photo',
        'social_links',
        'skills',
        'education',
        'experience',
        'joined_date',
        'is_featured',
        'is_active',
        'sort_order',
        'meta',
    ];

    protected $casts = [
        'joined_date' => 'date',
        'social_links' => 'array',
        'skills' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'meta' => 'array',
    ];

    // Boot method to auto-generate slug
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($team) {
            if (empty($team->slug)) {
                $team->slug = Str::slug($team->name);
            }
        });
        
        static::updating(function ($team) {
            if ($team->isDirty('name') && empty($team->slug)) {
                $team->slug = Str::slug($team->name);
            }
        });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')
                    ->orderBy('created_at', 'desc');
    }

    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    // Accessors
    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    public function getShortBioAttribute()
    {
        if ($this->attributes['short_bio']) {
            return $this->attributes['short_bio'];
        }
        
        return $this->bio ? Str::limit(strip_tags($this->bio), 150) : null;
    }

    public function getFullNameAttribute()
    {
        return $this->name;
    }

    public function getStatusDisplayAttribute()
    {
        return $this->is_active ? 'Active' : 'Inactive';
    }

    public function getYearsOfExperienceAttribute()
    {
        if ($this->joined_date) {
            return $this->joined_date->diffInYears(now());
        }
        
        return 0;
    }

    public function getSocialLinksFormattedAttribute()
    {
        if (!$this->social_links) {
            return [];
        }

        $formatted = [];
        foreach ($this->social_links as $platform => $url) {
            $formatted[] = [
                'platform' => ucfirst($platform),
                'url' => $url,
                'icon' => $this->getSocialIcon($platform)
            ];
        }

        return $formatted;
    }

    private function getSocialIcon($platform)
    {
        $icons = [
            'linkedin' => 'fab fa-linkedin',
            'twitter' => 'fab fa-twitter',
            'facebook' => 'fab fa-facebook',
            'instagram' => 'fab fa-instagram',
            'github' => 'fab fa-github',
            'website' => 'fas fa-globe'
        ];

        return $icons[strtolower($platform)] ?? 'fas fa-link';
    }
}
