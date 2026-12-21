<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'source',
        'name',
        'organization_name',
        'contact_person',
        'email',
        'phone',
        'website',
        'logo',
        'partnership_type',
        'message',
        'interest_status',
        'admin_notes',
        'status',
        'is_approved',
        'featured',
        'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
        'is_approved' => 'boolean',
        'featured' => 'boolean',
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

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')
                    ->orderBy('created_at', 'desc');
    }

    // Interest status scopes
    public function scopeInterestPending($query)
    {
        return $query->where('source', 'interest')->where('interest_status', 'pending');
    }

    public function scopeInterestReviewed($query)
    {
        return $query->where('source', 'interest')->where('interest_status', 'reviewed');
    }

    public function scopeInterestApproved($query)
    {
        return $query->where('source', 'interest')->where('interest_status', 'approved');
    }

    public function scopeInterestRejected($query)
    {
        return $query->where('source', 'interest')->where('interest_status', 'rejected');
    }

    // Accessors
    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    public function getShortDescriptionAttribute()
    {
        return strlen($this->description) > 150 
            ? substr($this->description, 0, 150) . '...' 
            : $this->description;
    }

    public function getPartnershipTypeDisplayAttribute()
    {
        $types = [
            'sponsor' => 'Sponsor',
            'vendor' => 'Vendor',
            'community' => 'Community Partner',
            'academic' => 'Academic Institution',
            'government' => 'Government Agency',
            'other' => 'Other'
        ];
        
        return $types[$this->partnership_type] ?? 'Not Specified';
    }

    public function getStatusDisplayAttribute()
    {
        if (!$this->is_approved) {
            return 'Pending Approval';
        }
        
        return $this->status ? 'Active' : 'Inactive';
    }
}
