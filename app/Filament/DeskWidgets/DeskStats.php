<?php

namespace App\Filament\DeskWidgets;

use App\Models\TimelineBar;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Timeline', (string) TimelineBar::query()->count())
                ->description('Timeline records')
                ->color('primary'),
        ];
    }
}
