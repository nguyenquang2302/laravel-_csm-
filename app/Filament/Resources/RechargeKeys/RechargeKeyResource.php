<?php

namespace App\Filament\Resources\RechargeKeys;

use App\Filament\Resources\RechargeKeys\Pages;
use App\Models\RechargeCard;
use App\Models\RechargeKey;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class RechargeKeyResource extends Resource
{
    protected static ?string $model = RechargeKey::class;

    protected static ?string $navigationLabel = 'Recharge Keys';

    protected static ?string $modelLabel = 'Recharge Key';

    protected static ?string $pluralModelLabel = 'Recharge Keys';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-key';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Chưa cần form tạo thủ công.
            ]);
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() === true;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('CardId')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('CardKey')
                    ->label('Key')
                    ->searchable(),

                Tables\Columns\TextColumn::make('CardValue')
                    ->label('Mệnh giá')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('ExpiryDate')
                    ->label('Hạn sử dụng')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('Status')
                    ->label('Trạng thái')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ((int) $state) {
                        0 => 'Chưa mua',
                        1 => 'Đang chờ thanh toán',
                        2 => 'Đã thanh toán',
                        default => 'Không xác định',
                    }),

                Tables\Columns\TextColumn::make('SoldUserId')
                    ->label('User')
                    ->default('-'),

                Tables\Columns\TextColumn::make('PendingSince')
                    ->label('Bắt đầu thanh toán')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('PaidAt')
                    ->label('Thanh toán')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('Status')
                    ->options([
                        0 => 'Chưa mua',
                        1 => 'Đang chờ thanh toán',
                        2 => 'Đã thanh toán',
                    ]),
            ])
            ->actions([
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ])
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRechargeKeys::route('/'),
        ];
    }
}
