<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimelineStep extends Model
{
    protected $fillable = [
        'step',
        'title',
        'subtitle',
    ];

    protected $casts = [
        'step' => 'integer',
    ];
}
