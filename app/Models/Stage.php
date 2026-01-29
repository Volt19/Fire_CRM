<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stage extends Model
{
    use HasFactory, SoftDeletes;


    protected $fillable = [
        'name',
        'order_index',
    ];

    // Relationships
    public function dealStages()
    {
        return $this->hasMany(DealStage::class);
    }

    public function deals()
    {
        return $this->hasManyThrough(Deal::class, DealStage::class);
    }

    // Scopes
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_index');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('name', ['lead', 'qualified', 'proposal', 'won', 'lost']);
    }

    // Methods
    public function isFinal()
    {
        return in_array($this->name, ['won', 'lost']);
    }
}