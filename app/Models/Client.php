<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'company_name',
        'industry',
        'description',
        'logo',
        'website',
        'email',
        'phone',
        'address',
        'contact_person',
        'contact_position',
        'contact_email',
        'contact_phone',
        'social_links',
        'status',
        'is_featured',
        'sort_order',
        'partnership_start_date',
        'partnership_end_date',
        'testimonial',
        'testimonial_rating',
        'meta',
    ];

    protected $casts = [
        'social_links' => 'array',
        'meta' => 'array',
        'is_featured' => 'boolean',
        'partnership_start_date' => 'date',
        'partnership_end_date' => 'date',
        'testimonial_rating' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($client) {
            if (empty($client->slug)) {
                $client->slug = Str::slug($client->name);
            }
        });

        static::updating(function ($client) {
            if ($client->isDirty('name') && empty($client->slug)) {
                $client->slug = Str::slug($client->name);
            }
        });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeByIndustry($query, $industry)
    {
        return $query->where('industry', $industry);
    }

    public function scopeWithTestimonials($query)
    {
        return $query->whereNotNull('testimonial');
    }

    // Accessors
    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    public function getShortDescriptionAttribute()
    {
        return $this->description ? Str::limit($this->description, 150) : null;
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'active' => 'Active',
            'inactive' => 'Inactive',
            'pending' => 'Pending',
            default => 'Unknown'
        };
    }

    public function getPartnershipDurationAttribute()
    {
        if (!$this->partnership_start_date) {
            return null;
        }

        $start = $this->partnership_start_date;
        $end = $this->partnership_end_date ?? now();
        
        return $start->diffInMonths($end) . ' months';
    }

    public function getFormattedSocialLinksAttribute()
    {
        if (!$this->social_links) {
            return [];
        }

        $formatted = [];
        foreach ($this->social_links as $platform => $url) {
            if ($url) {
                $formatted[] = [
                    'platform' => $platform,
                    'url' => $url,
                    'icon' => $this->getSocialIcon($platform)
                ];
            }
        }

        return $formatted;
    }

    public function getTestimonialRatingStarsAttribute()
    {
        if (!$this->testimonial_rating) {
            return '';
        }

        return str_repeat('★', $this->testimonial_rating) . str_repeat('☆', 5 - $this->testimonial_rating);
    }

    private function getSocialIcon($platform)
    {
        return match(strtolower($platform)) {
            'facebook' => 'fab fa-facebook-f',
            'twitter' => 'fab fa-twitter',
            'linkedin' => 'fab fa-linkedin-in',
            'instagram' => 'fab fa-instagram',
            'youtube' => 'fab fa-youtube',
            'website' => 'fas fa-globe',
            default => 'fas fa-link'
        };
    }
}
