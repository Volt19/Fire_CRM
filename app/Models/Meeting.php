<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Meeting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'contact_id',
        'created_by',
        'scheduled_on',
        'reminder_at',
        'notes',
        'status',
    ];

    protected $casts = [
        'scheduled_on' => 'datetime',
        'reminder_at' => 'datetime',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function notes()
    {
        return $this->belongsToMany(Note::class, 'meetings_notes');
    }

    // Scopes
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_on', '>', now())
                    ->where('status', 'scheduled');
    }

    public function scopePast($query)
    {
        return $query->where('scheduled_on', '<', now())
                    ->orWhere('status', 'done');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    // Methods
    public function isUpcoming()
    {
        return $this->status === 'scheduled' && $this->scheduled_on > now();
    }

    public function markAsDone()
    {
        $this->update(['status' => 'done']);
    }

    public function cancel()
    {
        $this->update(['status' => 'cancelled']);
    }
}