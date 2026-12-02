<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Lead;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $since = now()->subDays(30);
        $next = Client::query()->where('measure_at', '>=', now())->orderBy('measure_at')->first();

        return [
            Stat::make('Заявок с сайта за 30 дней', Lead::query()->where('created_at', '>=', $since)->count())
                ->description('всего '.Lead::query()->count()),
            Stat::make('Клиентов в базе', Client::query()->count())
                ->description('новых за 30 дней: '.Client::query()->where('created_at', '>=', $since)->count()),
            Stat::make('Замеров впереди', Client::query()->where('measure_at', '>=', now())->count())
                ->description($next ? 'ближайший '.$next->measure_at->timezone('Europe/Minsk')->format('d.m H:i') : 'не назначено'),
        ];
    }
}
