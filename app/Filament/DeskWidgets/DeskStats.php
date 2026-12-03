<?php

namespace App\Filament\DeskWidgets;

use App\Models\TransportComplianceRecord;
use App\Models\TransportComplianceParty;
use App\Models\TransportComplianceCash;
use App\Models\TransportComplianceCrew;
use App\Models\TransportComplianceSupply;
use App\Models\TransportComplianceDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Transport Compliance', (string) TransportComplianceRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Transport Compliance', (string) TransportComplianceParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Primeline', (string) TransportComplianceCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Toronto', (string) TransportComplianceCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Transport Compliance', (string) TransportComplianceSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Primeline', (string) TransportComplianceDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
