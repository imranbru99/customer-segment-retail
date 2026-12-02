<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerSegmentRetailRecord;
use App\Models\CustomerSegmentRetailParty;
use App\Models\CustomerSegmentRetailCash;
use App\Models\CustomerSegmentRetailCrew;
use App\Models\CustomerSegmentRetailSupply;
use App\Models\CustomerSegmentRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Customer Segment Retail', (string) CustomerSegmentRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Customer Segment Retail', (string) CustomerSegmentRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightworks', (string) CustomerSegmentRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) CustomerSegmentRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Customer Segment Retail', (string) CustomerSegmentRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightworks', (string) CustomerSegmentRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
