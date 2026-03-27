<?php

namespace App\Filament\Resources\SubmissionStatuses\Pages;

use App\Filament\Resources\SubmissionStatuses\SubmissionStatusResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSubmissionStatus extends EditRecord
{
    protected static string $resource = SubmissionStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
