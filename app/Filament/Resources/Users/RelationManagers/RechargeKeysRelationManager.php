<?php

namespace App\Filament\Resources\Users\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RechargeKeysRelationManager extends RelationManager
{
    protected static string $relationship = 'rechargeKeys';

    protected static ?string $title = 'Lịch sử key đã mua';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('CardKey')
            ->columns([
                TextColumn::make('CardId')
                    ->label('Card ID')
                    ->sortable(),

                TextColumn::make('CardKey')
                    ->label('Key')
                    ->searchable(),

                TextColumn::make('CardValue')
                    ->label('Mệnh giá')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('ExpiryDate')
                    ->label('Ngày hết hạn')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('SoldDate')
                    ->label('Ngày mua')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('SoldTime')
                    ->label('Giờ mua')
                    ->sortable(),
            ])
            ->defaultSort('SoldDate', 'desc')
            ->defaultSort('SoldTime', 'desc')
            ->headerActions([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}