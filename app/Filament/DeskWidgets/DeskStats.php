<?php

namespace App\Filament\DeskWidgets;

use App\Models\CountryBusinessManagerRecord;
use App\Models\CountryBusinessManagerParty;
use App\Models\CountryBusinessManagerCash;
use App\Models\CountryBusinessManagerCrew;
use App\Models\CountryBusinessManagerSupply;
use App\Models\CountryBusinessManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Country Business Manager', (string) CountryBusinessManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Country Business Manager', (string) CountryBusinessManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Harborwest', (string) CountryBusinessManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) CountryBusinessManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Country Business Manager', (string) CountryBusinessManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Harborwest', (string) CountryBusinessManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
