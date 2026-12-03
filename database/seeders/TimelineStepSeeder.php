<?php

namespace Database\Seeders;

use App\Models\TimelineStep;
use Illuminate\Database\Seeder;

class TimelineStepSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            [
                'step' => 1,
                'title' => 'Make project',
                'subtitle' => 'Start with a problem you care about. Ship something small and real.',
            ],
            [
                'step' => 2,
                'title' => 'Deploy',
                'subtitle' => 'Get it out into the world.',
            ],
            [
                'step' => 3,
                'title' => 'Achievements',
                'subtitle' => 'Collect your digital trophies.',
            ],
        ];

        foreach ($steps as $step) {
            TimelineStep::updateOrCreate(
                ['step' => $step['step']],
                [
                    'title' => $step['title'],
                    'subtitle' => $step['subtitle'],
                ]
            );
        }
    }
}
