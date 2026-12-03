<?php

use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\CurriculumItemController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\StatController;
use App\Http\Controllers\Admin\TimelineCardController;
use App\Http\Controllers\Admin\WhyChooseCardController;
use App\Http\Controllers\CurriculumPageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JoinController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/curriculum', [CurriculumPageController::class, 'index'])->name('curriculum');

Route::post('/join', [JoinController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('join.store');

Route::middleware('auth')->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        Route::get('/stats', [StatController::class, 'index'])->name('stats.index');
        Route::get('/stats/{stat}/edit', [StatController::class, 'edit'])->name('stats.edit');
        Route::post('/stats/{stat}', [StatController::class, 'update'])->name('stats.update');

        Route::get('/why-choose', [WhyChooseCardController::class, 'index'])->name('why-choose.index');
        Route::get('/why-choose/{whyChoose}/edit', [WhyChooseCardController::class, 'edit'])->name('why-choose.edit');
        Route::post('/why-choose/{whyChoose}', [WhyChooseCardController::class, 'update'])->name('why-choose.update');

        Route::get('/curriculum', [CurriculumItemController::class, 'index'])->name('curriculum.index');
        Route::get('/curriculum/{curriculum}/edit', [CurriculumItemController::class, 'edit'])->name('curriculum.edit');
        Route::post('/curriculum/{curriculum}', [CurriculumItemController::class, 'update'])->name('curriculum.update');

        Route::get('/timeline', [TimelineCardController::class, 'index'])->name('timeline.index');
        Route::post('/timeline', [TimelineCardController::class, 'store'])->name('timeline.store');
        Route::get('/timeline/{timeline}/edit', [TimelineCardController::class, 'edit'])->name('timeline.edit');
        Route::post('/timeline/{timeline}', [TimelineCardController::class, 'update'])->name('timeline.update');
        Route::delete('/timeline/{timeline}', [TimelineCardController::class, 'destroy'])->name('timeline.destroy');
        Route::post('/timeline/steps/{step}', [TimelineCardController::class, 'updateStep'])->name('timeline.steps.update');
        Route::post('/timeline/extra-text', [TimelineCardController::class, 'updateExtraText'])->name('timeline.extra-text.update');

        Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
        Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
        Route::get('/partners/{partner}/edit', [PartnerController::class, 'edit'])->name('partners.edit');
        Route::post('/partners/{partner}', [PartnerController::class, 'update'])->name('partners.update');
        Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');

        Route::get('/curriculum-table', [CurriculumController::class, 'index'])->name('curriculum-table.index');

        Route::get('/curriculum-table/grades/{grade}', [CurriculumController::class, 'editGrade'])->name('curriculum-table.grades.edit');
        Route::post('/curriculum-table/grades/{grade}', [CurriculumController::class, 'updateGrade'])->name('curriculum-table.grades.update');

        Route::get('/curriculum-table/semesters/{semester}', [CurriculumController::class, 'editSemester'])->name('curriculum-table.semesters.edit');
        Route::post('/curriculum-table/semesters/{semester}', [CurriculumController::class, 'updateSemester'])->name('curriculum-table.semesters.update');
        Route::post('/curriculum-table/semesters/{semester}/modules', [CurriculumController::class, 'storeModule'])->name('curriculum-table.modules.store');

        Route::get('/curriculum-table/modules/{module}/edit', [CurriculumController::class, 'editModule'])->name('curriculum-table.modules.edit');
        Route::post('/curriculum-table/modules/{module}', [CurriculumController::class, 'updateModule'])->name('curriculum-table.modules.update');
        Route::delete('/curriculum-table/modules/{module}', [CurriculumController::class, 'destroyModule'])->name('curriculum-table.modules.destroy');
    });
});

require __DIR__.'/auth.php';
