<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'created_by',
        'title',
        'value',
        'status',
        'opened_at',
        'closed_at',
        'description',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'opened_at' => 'date',
        'closed_at' => 'date',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function stages()
    {
        return $this->hasMany(DealStage::class);
    }

    public function currentStage()
    {
        return $this->hasOne(DealStage::class)->latestOfMany('changed_at');
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['lead', 'qualified', 'proposal'])
                    ->whereNull('closed_at');
    }

    public function scopeClosed($query)
    {
        return $query->whereIn('status', ['won', 'lost'])
                    ->whereNotNull('closed_at');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeWon($query)
    {
        return $query->where('status', 'won');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    // Methods
    public function close($status, $closedAt = null)
    {
        $this->update([
            'status' => $status,
            'closed_at' => $closedAt ?? now(),
        ]);
    }

    public function isOpen()
    {
        return in_array($this->status, ['lead', 'qualified', 'proposal']) && is_null($this->closed_at);
    }

    public function isWon()
    {
        return $this->status === 'won';
    }

    public function totalValue()
    {
        return $this->value;
    }
}