<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimelineStep extends Model
{
    protected $fillable = [
        'step',
        'title',
        'subtitle',
        'intro_text',
        'beginner_title',
        'beginner_text',
    ];

    protected $casts = [
        'step' => 'integer',
    ];
}
