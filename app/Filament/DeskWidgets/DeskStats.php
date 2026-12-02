<?php

namespace App\Filament\DeskWidgets;

use App\Models\CateringManagerRecord;
use App\Models\CateringManagerParty;
use App\Models\CateringManagerCash;
use App\Models\CateringManagerCrew;
use App\Models\CateringManagerSupply;
use App\Models\CateringManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Catering Manager', (string) CateringManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Catering Manager', (string) CateringManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvetdesk', (string) CateringManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) CateringManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Catering Manager', (string) CateringManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvetdesk', (string) CateringManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
