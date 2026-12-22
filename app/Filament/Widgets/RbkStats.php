<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Bewertungs\BewertungResource;
use App\Filament\Resources\Ladens\LadenResource;
use App\Models\Bewertung;
use App\Models\Laden;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RbkStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $offen = Bewertung::where('freigegeben', false)->count();
        $neu = Bewertung::where('created_at', '>=', now()->subDays(7))->count();

        return [
            Stat::make('Läden', Laden::count())
                ->description(Laden::where('halal_zertifiziert', true)->count().' zertifiziert · '.Laden::where('ist_demo', true)->count().' Demo')
                ->icon('heroicon-o-building-storefront')
                ->url(LadenResource::getUrl()),
            Stat::make('Ø Halal-Bewertung', number_format((float) Laden::avg('halal_bewertung'), 1, ',', ''))
                ->description('unsere Einschätzung, 0–5')
                ->icon('heroicon-o-moon'),
            Stat::make('Bewertungen', Bewertung::count())
                ->description("{$neu} in den letzten 7 Tagen")
                ->icon('heroicon-o-chat-bubble-left-right')
                ->url(BewertungResource::getUrl()),
            Stat::make('Warten auf Freigabe', $offen)
                ->color($offen > 0 ? 'warning' : 'success')
                ->icon('heroicon-o-shield-check')
                ->url(BewertungResource::getUrl('index', ['filters' => ['freigegeben' => ['value' => '0']]])),
        ];
    }
}
