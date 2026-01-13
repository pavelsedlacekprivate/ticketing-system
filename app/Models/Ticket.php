<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'title',
        'description',
        'status',
        'company_id',
        'created_by_user_id',
        'assignee_id',
        'inquiry_date',
        'opened_date',
        'last_review_date',
        'closed_date',
    ];

    protected $casts = [
        'inquiry_date' => 'datetime',
        'opened_date' => 'datetime',
        'last_review_date' => 'datetime',
        'closed_date' => 'datetime',
    ];

    // Relationships
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ticket_participants')
            ->withPivot('is_lead')
            ->withTimestamps();
    }

    public function estimates(): HasMany
    {
        return $this->hasMany(Estimate::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function approvalRequests(): HasMany
    {
        return $this->hasMany(ApprovalRequest::class);
    }

    public function urgencyReminders(): HasMany
    {
        return $this->hasMany(UrgencyReminder::class);
    }
}