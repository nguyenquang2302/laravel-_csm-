<?php

namespace App\Filament\Resources\RechargeKeys\Pages;

use App\Filament\Resources\RechargeKeys\RechargeKeyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRechargeKey extends EditRecord
{
    protected static string $resource = RechargeKeyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
