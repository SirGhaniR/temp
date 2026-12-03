<?php

namespace App\Providers;

use App\Models\CurriculumItem;
use App\Models\Partner;
use App\Models\Stat;
use App\Models\TimelineCard;
use App\Models\TimelineStep;
use App\Models\WhyChooseCard;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['home', 'sections.*'], function ($view) {
            $view->with([
                'stats' => Stat::orderBy('order')->get(),
                'whyChooseCards' => WhyChooseCard::orderBy('order')->get(),
                'curriculumItems' => CurriculumItem::orderBy('order')->get(),
                'timelineCards' => TimelineCard::orderBy('order')->get()->groupBy('step'),
                'timelineSteps' => TimelineStep::orderBy('step')->get()->keyBy('step'),
                'partners' => Partner::orderBy('order')->get(),
            ]);
        });
    }
}
