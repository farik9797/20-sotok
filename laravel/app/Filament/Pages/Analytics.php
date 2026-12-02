<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AnalyticsStats;
use App\Filament\Widgets\ClientsBySourceChart;
use App\Filament\Widgets\ClientsByStatusChart;
use App\Filament\Widgets\LeadsByMonthChart;
use App\Filament\Widgets\LeadsByPageChart;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

/** Статистика по заявкам и клиентам: по месяцам, источникам, статусам и страницам сайта. */
class Analytics extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Аналитика';

    protected static ?string $title = 'Аналитика';

    protected static ?int $navigationSort = 3;

    protected function getHeaderWidgets(): array
    {
        return [AnalyticsStats::class, LeadsByMonthChart::class, ClientsBySourceChart::class, ClientsByStatusChart::class, LeadsByPageChart::class];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return ['default' => 1, 'lg' => 2];
    }
}
