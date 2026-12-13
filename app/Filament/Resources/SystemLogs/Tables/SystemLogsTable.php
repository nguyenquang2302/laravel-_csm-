<?php

namespace App\Filament\Resources\SystemLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SystemLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('SystemLogId')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('MachineName')
                    ->label('Máy')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('IPAddress')
                    ->label('IP')
                    ->searchable(),

                TextColumn::make('UserId')
                    ->label('User ID')
                    ->sortable(),

                TextColumn::make('EnterDate')
                    ->label('Ngày vào')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('EnterTime')
                    ->label('Giờ vào')
                    ->time('H:i:s')
                    ->sortable(),

                TextColumn::make('EndDate')
                    ->label('Ngày ra')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('EndTime')
                    ->label('Giờ ra')
                    ->time('H:i:s')
                    ->sortable(),

                TextColumn::make('Status')
                    ->label('Trạng thái')
                    ->badge()
                    ->formatStateUsing(function ($state): string {
                        return match ((int) $state) {
                            1 => 'Ready',
                            2 => 'Off',
                            3 => 'Đang sử dụng',
                            4 => 'Warning',
                            default => 'Không xác định',
                        };
                    })
                    ->color(function ($state): string {
                        return match ((int) $state) {
                            1 => 'info',
                            2 => 'gray',
                            3 => 'success',
                            4 => 'warning',
                            default => 'danger',
                        };
                    })
                    ->sortable(),

                TextColumn::make('TimeUsed')
                    ->label('Phút sử dụng')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('MoneyUsed')
                    ->label('Tiền sử dụng')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('Note')
                    ->label('Ghi chú')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                SelectFilter::make('Status')
                    ->label('Trạng thái')
                    ->options([
                        1 => 'Ready',
                        2 => 'Off',
                        3 => 'Đang sử dụng',
                        4 => 'Warning',
                    ]),

                SelectFilter::make('MachineName')
                    ->label('Máy')
                    ->options(function () {
                        return \App\Models\SystemLog::query()
                            ->select('MachineName')
                            ->whereNotNull('MachineName')
                            ->distinct()
                            ->orderBy('MachineName')
                            ->pluck('MachineName', 'MachineName')
                            ->toArray();
                    }),

                Filter::make('EnterDate')
                    ->schema([
                        \Filament\Forms\Components\DatePicker::make('from')
                            ->label('Từ ngày'),

                        \Filament\Forms\Components\DatePicker::make('to')
                            ->label('Đến ngày'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $query, $date) =>
                                    $query->whereDate('EnterDate', '>=', $date)
                            )
                            ->when(
                                $data['to'] ?? null,
                                fn (Builder $query, $date) =>
                                    $query->whereDate('EnterDate', '<=', $date)
                            );
                    }),
            ])

            ->recordActions([
                \Filament\Actions\ViewAction::make(),
            ])

            ->toolbarActions([])

            ->defaultSort(
                'SystemLogId',
                'desc'
            );
    }
}

