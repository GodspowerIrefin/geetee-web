<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'organization',
        'address',
        'phone',
        'email',
        'notes',
        'project_ids',
        'status',
    ];

    protected $casts = [
        'project_ids' => 'array',
    ];

    /**
     * Related projects for this quote request.
     * Helper to fetch Project models by stored IDs.
     */
    public function projects()
    {
        return Project::whereIn('id', $this->project_ids ?? [])->get();
    }
}

