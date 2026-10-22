<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CurriculumGrade;
use App\Models\CurriculumSemester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CurriculumController extends Controller
{
    public function index(): View
    {
        return view('admin.curriculum-table.index', [
            'grades' => CurriculumGrade::with('semesters.modules')
                ->orderBy('order')
                ->get(),
        ]);
    }

    public function editGrade(CurriculumGrade $grade): View
    {
        return view('admin.curriculum-table.grade', ['grade' => $grade]);
    }

    public function updateGrade(Request $request, CurriculumGrade $grade): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:2000'],
        ]);

        $grade->update($validated);

        return redirect()
            ->route('admin.curriculum-table.index')
            ->with('status', 'Grade header updated.');
    }

    public function editSemester(CurriculumSemester $semester): View
    {
        return view('admin.curriculum-table.semester', [
            'semester' => $semester->load('grade', 'modules'),
        ]);
    }

    public function updateSemester(Request $request, CurriculumSemester $semester): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $semester->update($validated);

        return redirect()
            ->route('admin.curriculum-table.semesters.edit', $semester)
            ->with('status', 'Semester title updated.');
    }
}
