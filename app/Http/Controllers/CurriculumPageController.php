<?php

namespace App\Http\Controllers;

use App\Models\CurriculumGrade;
use Illuminate\View\View;

class CurriculumPageController extends Controller
{
    public function index(): View
    {
        return view('curriculum.index', [
            'grades' => CurriculumGrade::with(['semesters.modules'])
                ->orderBy('order')
                ->get(),
        ]);
    }
}
