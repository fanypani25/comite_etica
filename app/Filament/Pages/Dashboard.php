<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    public function getMaxContentWidth(): Width|string|null
    {
        return 'full';
    }

    public function getColumns(): int | array
    {
        return 1;
    }

    public function getTitle(): string|Htmlable
    {
        return 'Escritorio';
    }
}
