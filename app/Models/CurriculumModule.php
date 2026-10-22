<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumModule extends Model
{
    protected $fillable = ['semester_id', 'order', 'title', 'description', 'goal'];

    protected $casts = ['order' => 'integer'];

    public function semester(): BelongsTo
    {
        return $this->belongsTo(CurriculumSemester::class, 'semester_id');
    }
}
