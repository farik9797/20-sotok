<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use Filament\Widgets\ChartWidget;

class ClientsByStatusChart extends ChartWidget
{
    protected ?string $heading = 'Клиенты по статусам';

    protected ?string $maxHeight = '260px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $by = Client::query()->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return [
            'datasets' => [['data' => array_map(fn ($k) => (int) ($by[$k] ?? 0), array_keys(Client::STATUSES)), 'backgroundColor' => ClientsBySourceChart::PALETTE, 'borderWidth' => 0]],
            'labels' => array_values(Client::STATUSES),
        ];
    }
}
