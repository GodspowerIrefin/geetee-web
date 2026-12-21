<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class EventRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'organization',
        'event_type',
        'registration_type',
        'amount',
        'payment_method',
        'payment_status',
        'payment_reference',
        'special_requirements',
        'status',
        'attended',
        'event_date',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    // Accessor for full name
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->first_name . ' ' . $this->last_name,
        );
    }

    // Event type options
    public static function getEventTypes()
    {
        return [
            'leadership' => 'Leadership Development Institute',
            'relationship' => 'Relationship Education',
            'manhood' => 'Manhood & Fatherhood Academy',
            'values' => 'Values-Based Education',
            'character' => 'Character Development',
            'community' => 'Community Outreach',
        ];
    }

    // Get event type label
    public function getEventTypeLabel()
    {
        $types = self::getEventTypes();
        return $types[$this->event_type] ?? $this->event_type;
    }

    // Check if registration is paid
    public function isPaid()
    {
        return $this->registration_type === 'paid';
    }

    // Check if payment is completed
    public function isPaymentCompleted()
    {
        return $this->payment_status === 'completed';
    }

    // Scope for filtering by event type
    public function scopeByEventType($query, $eventType)
    {
        return $query->where('event_type', $eventType);
    }

    // Scope for filtering by payment status
    public function scopeByPaymentStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    // Scope for filtering by registration status
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}