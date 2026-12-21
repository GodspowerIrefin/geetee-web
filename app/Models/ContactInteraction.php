<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInteraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id',
        'admin_id',
        'type',
        'message',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function admin()
    {
        // Assuming default User model
        return $this->belongsTo(User::class, 'admin_id');
    }
}

