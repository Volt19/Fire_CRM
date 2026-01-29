<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'name',
        'email',
        'phone',
    ];

    /**
     * Get the company that owns the contact.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the meetings for the contact.
     */
    public function meetings(): BelongsToMany
    {
        return $this->belongsToMany(Meeting::class, 'meeting_contact')
                    ->withTimestamps();
    }

    /**
     * Alternative: If meetings are directly related via contact_id
     */
    public function meetingsViaContactId(): HasMany
    {
        return $this->hasMany(Meeting::class, 'contact_id');
    }

    /**
     * Get the notes for the contact.
     */
    public function notes(): BelongsToMany
    {
        return $this->belongsToMany(Note::class, 'contact_notes')
                    ->withTimestamps();
    }

    /**
     * Get notes created by this contact (if author_id is contact_id)
     */
    public function authoredNotes(): HasMany
    {
        return $this->hasMany(Note::class, 'author_id');
    }
}