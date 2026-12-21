<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'position',
        'company',
        'testimonial',
        'image',
        'rating',
        'status',
        'featured',
        'sort_order'
    ];

    protected $casts = [
        'status' => 'boolean',
        'featured' => 'boolean',
        'rating' => 'integer',
        'sort_order' => 'integer'
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeByRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }

    public function scopeHighRated($query)
    {
        return $query->where('rating', '>=', 4);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')
                    ->orderBy('created_at', 'desc');
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getShortTestimonialAttribute()
    {
        return strlen($this->testimonial) > 200 
            ? substr($this->testimonial, 0, 200) . '...' 
            : $this->testimonial;
    }

    public function getFullNameAttribute()
    {
        $name = $this->name;
        if ($this->position) {
            $name .= ', ' . $this->position;
        }
        if ($this->company) {
            $name .= ' at ' . $this->company;
        }
        return $name;
    }

    public function getRatingStarsAttribute()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}
