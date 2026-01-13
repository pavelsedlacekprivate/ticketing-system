<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UrgencyReminder extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'ticket_id',
        'sent_to_user_id',
        'sent_at',
        'reminder_type',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // Relationships
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function sentTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_to_user_id');
    }
}