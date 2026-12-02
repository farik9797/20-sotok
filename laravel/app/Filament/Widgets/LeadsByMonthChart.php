<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Lead;
use Carbon\CarbonImmutable;
use Filament\Widgets\ChartWidget;

/** Заявки с сайта и новые клиенты (все источники) за 12 месяцев, по минскому времени. */
class LeadsByMonthChart extends ChartWidget
{
    protected ?string $heading = 'Заявки и новые клиенты по месяцам';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    private const MONTHS = ['янв', 'фев', 'мар', 'апр', 'май', 'июн', 'июл', 'авг', 'сен', 'окт', 'ноя', 'дек'];

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return ['scales' => ['y' => ['ticks' => ['precision' => 0]]]];
    }

    protected function getData(): array
    {
        $first = CarbonImmutable::now('Europe/Minsk')->startOfMonth()->subMonths(11);
        $keys = array_map(fn ($i) => $first->addMonths($i)->format('Y-m'), range(0, 11));
        $count = function (string $model) use ($first, $keys): array {
            $by = array_fill_keys($keys, 0);
            foreach ($model::query()->where('created_at', '>=', $first->utc())->pluck('created_at') as $t) {
                $by[$t->timezone('Europe/Minsk')->format('Y-m')]++;
            }

            return array_values($by);
        };

        return [
            'datasets' => [
                ['label' => 'Заявки с сайта', 'data' => $count(Lead::class), 'backgroundColor' => '#D4A12A', 'borderRadius' => 6],
                ['label' => 'Новые клиенты', 'data' => $count(Client::class), 'backgroundColor' => '#7FB08A', 'borderRadius' => 6],
            ],
            'labels' => array_map(fn ($k) => self::MONTHS[(int) substr($k, 5) - 1].' '.substr($k, 2, 2), $keys),
        ];
    }
}
