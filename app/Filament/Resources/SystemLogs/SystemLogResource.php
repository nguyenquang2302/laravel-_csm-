<?php

namespace App\Filament\Resources\SystemLogs;

use App\Filament\Resources\SystemLogs\Pages\ListSystemLogs;
use App\Filament\Resources\SystemLogs\Pages\ViewSystemLog;
use App\Filament\Resources\SystemLogs\Schemas\SystemLogInfolist;
use App\Filament\Resources\SystemLogs\Tables\SystemLogsTable;
use App\Models\SystemLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\SystemLogs\Pages\AnalyzeSystemLogs;

class SystemLogResource extends Resource
{
    protected static ?string $model = SystemLog::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'System Logs';

    protected static ?string $modelLabel = 'System Log';

    protected static ?string $pluralModelLabel = 'System Logs';

    protected static string|\UnitEnum|null $navigationGroup = 'CSM';

    public static function infolist(Schema $schema): Schema
    {
        return SystemLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SystemLogsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'analyze' => AnalyzeSystemLogs::route('/analyze'),
            'index' => ListSystemLogs::route('/'),
            'view' => ViewSystemLog::route('/{record}'),
        ];
    }
}
