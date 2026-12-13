<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Pages\Page;

class SessionTimeSimulation extends Page
{
    protected static ?string $title = 'Mô phỏng khung giờ phiên chơi';

    protected string $view = 'filament.pages.session-time-simulation';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }
}
