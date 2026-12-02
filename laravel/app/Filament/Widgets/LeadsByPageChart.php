<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use Filament\Widgets\ChartWidget;

/** С каких страниц сайта отправляют калькулятор — какие страницы приводят заявки. */
class LeadsByPageChart extends ChartWidget
{
    protected ?string $heading = 'Заявки по страницам сайта';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return ['indexAxis' => 'y', 'plugins' => ['legend' => ['display' => false]], 'scales' => ['x' => ['ticks' => ['precision' => 0]]]];
    }

    protected function getData(): array
    {
        $by = [];
        foreach (Lead::query()->pluck('page') as $url) {
            $path = $url ? (parse_url($url, PHP_URL_PATH) ?: '/') : 'не указана';
            $by[$path] = ($by[$path] ?? 0) + 1;
        }
        arsort($by);
        $by = array_slice($by, 0, 10, true);

        return [
            'datasets' => [['label' => 'Заявок', 'data' => array_values($by), 'backgroundColor' => '#D4A12A', 'borderRadius' => 6]],
            'labels' => array_keys($by),
        ];
    }
}
