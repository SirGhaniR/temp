<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumSemester extends Model
{
    protected $fillable = ['grade_id', 'order', 'title'];

    protected $casts = ['order' => 'integer'];

    public function grade(): BelongsTo
    {
        return $this->belongsTo(CurriculumGrade::class, 'grade_id');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CurriculumModule::class, 'semester_id')->orderBy('order');
    }
}
