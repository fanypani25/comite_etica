<?php

namespace App\Filament\Resources\SubmissionStatuses\Pages;

use App\Filament\Resources\SubmissionStatuses\SubmissionStatusResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSubmissionStatus extends ViewRecord
{
    protected static string $resource = SubmissionStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
