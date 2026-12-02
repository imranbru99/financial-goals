<?php

namespace App\Filament\DeskWidgets;

use App\Models\MoneyAim;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Aims', (string) MoneyAim::query()->count())
                ->description('Aimoney records')
                ->color('primary'),
        ];
    }
}
