<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiFarmManagerRecord;
use App\Models\MultiFarmManagerParty;
use App\Models\MultiFarmManagerCash;
use App\Models\MultiFarmManagerCrew;
use App\Models\MultiFarmManagerSupply;
use App\Models\MultiFarmManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Farm Manager', (string) MultiFarmManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Farm Manager', (string) MultiFarmManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvetpost', (string) MultiFarmManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mexico City', (string) MultiFarmManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Farm Manager', (string) MultiFarmManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvetpost', (string) MultiFarmManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live diary rows')->color('primary'),
        ];
    }
}
