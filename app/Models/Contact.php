<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'service_required',
        'preferred_datetime',
        'agency_name_ori',
        'location',
        'notes',
        'status',
        'admin_notes',
        'ip_address',
        'user_agent',
        'read_at'
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'preferred_datetime' => 'datetime'
    ];

    // Scopes
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function interactions()
    {
        return $this->hasMany(\App\Models\ContactInteraction::class);
    }

    // Accessors
    public function getIsReadAttribute()
    {
        return !is_null($this->read_at);
    }

    // Methods
    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }

    public function markAsUnread()
    {
        $this->update(['read_at' => null]);
    }
}
