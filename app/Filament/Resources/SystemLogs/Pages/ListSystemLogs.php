<?php

namespace App\Filament\Resources\SystemLogs\Pages;

use App\Filament\Resources\SystemLogs\SystemLogResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListSystemLogs extends ListRecords
{
    protected static string $resource = SystemLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('analyze')
                ->label('Phân tích')
                ->icon('heroicon-o-chart-bar')
                ->url(
                    fn (): string =>
                        SystemLogResource::getUrl('analyze')
                ),
        ];
    }
}
