<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumGrade extends Model
{
    protected $fillable = ['order', 'title', 'intro'];

    protected $casts = ['order' => 'integer'];

    public function semesters(): HasMany
    {
        return $this->hasMany(CurriculumSemester::class, 'grade_id')->orderBy('order');
    }
}
