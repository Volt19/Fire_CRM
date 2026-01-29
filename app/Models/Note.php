<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
    use HasFactory, SoftDeletes;


    protected $fillable = [
        'company_id',
        'author_id',
        'template_name',
        'content',
    ];

    /**
     * Get the company that owns the note.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the author who created the note.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get the meetings that belong to the note.
     */
    public function meetings(): BelongsToMany
    {
        return $this->belongsToMany(Meeting::class, 'meetings_notes');
    }

    /**
     * Scope a query to only include notes of a specific template.
     */
    public function scopeOfTemplate($query, $templateName)
    {
        return $query->where('template_name', $templateName);
    }

    /**
     * Scope a query to only include notes for a specific company.
     */
    public function scopeForCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }
}