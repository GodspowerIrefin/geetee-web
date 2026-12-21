<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'client_name',
        'project_type',
        'status',
        'start_date',
        'end_date',
        'budget',
        'image',
        'gallery',
        'technologies',
        'project_url',
        'github_url',
        'is_featured',
        'is_published',
        'quotable',
        'sort_order',
        'meta',
        'service_id',
        'project_type_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'gallery' => 'array',
        'technologies' => 'array',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'quotable' => 'boolean',
        'sort_order' => 'integer',
        'meta' => 'array',
    ];

    // Boot method to auto-generate slug
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });
        
        static::updating(function ($project) {
            if ($project->isDirty('title') && empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')
                    ->orderBy('created_at', 'desc');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('project_type', $type);
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getShortDescriptionAttribute()
    {
        if ($this->attributes['short_description']) {
            return $this->attributes['short_description'];
        }
        
        return $this->description ? Str::limit(strip_tags($this->description), 150) : null;
    }

    public function getStatusDisplayAttribute()
    {
        $statuses = [
            'active' => 'Active',
            'completed' => 'Completed',
            'on_hold' => 'On Hold',
            'cancelled' => 'Cancelled'
        ];
        
        return $statuses[$this->status] ?? 'Unknown';
    }

    public function getProjectTypeDisplayAttribute()
    {
        $types = [
            'web' => 'Web Development',
            'mobile' => 'Mobile App',
            'consulting' => 'Consulting',
            'design' => 'Design',
            'other' => 'Other'
        ];
        
        return $types[$this->project_type] ?? 'Not Specified';
    }

    public function getDurationAttribute()
    {
        if ($this->start_date && $this->end_date) {
            return $this->start_date->diffInDays($this->end_date) . ' days';
        }
        
        return 'Not specified';
    }

    // Relationships
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function projectType()
    {
        return $this->belongsTo(ProjectType::class);
    }
}
