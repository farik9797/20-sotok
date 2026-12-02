<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use Filament\Widgets\ChartWidget;

/** Откуда приходят клиенты: сайт, звонки, Instagram, рекомендации… */
class ClientsBySourceChart extends ChartWidget
{
    protected ?string $heading = 'Откуда пришли клиенты';

    protected ?string $maxHeight = '260px';

    public const PALETTE = ['#D4A12A', '#7FB08A', '#6FA8DC', '#D98C6A', '#E3D3A3', '#9AA5B1'];

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $by = Client::query()->selectRaw('source, count(*) as n')->groupBy('source')->pluck('n', 'source');

        return [
            'datasets' => [['data' => array_map(fn ($k) => (int) ($by[$k] ?? 0), array_keys(Client::SOURCES)), 'backgroundColor' => self::PALETTE, 'borderWidth' => 0]],
            'labels' => array_values(Client::SOURCES),
        ];
    }
}
