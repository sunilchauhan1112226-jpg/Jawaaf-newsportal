<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Category;

class ArticlesChart extends ChartWidget
{
    protected ?string $heading = 'Articles Chart';

    protected function getData(): array
    {
        $categories = Category::withCount('articles')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Articles',
                    'data' => $categories->pluck('articles_count')->toArray(),
                    'backgroundColor' => ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'],
                ],
            ],
            'labels' => $categories->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
