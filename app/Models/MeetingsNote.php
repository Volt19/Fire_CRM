<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class MeetingsNote extends Pivot
{
    protected $table = 'meetings_notes';

    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'meeting_id',
        'note_id',
    ];
}