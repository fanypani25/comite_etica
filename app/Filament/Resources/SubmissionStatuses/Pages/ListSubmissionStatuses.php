<?php

namespace App\Filament\Resources\SubmissionStatuses\Pages;

use App\Filament\Resources\SubmissionStatuses\SubmissionStatusResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubmissionStatuses extends ListRecords
{
    protected static string $resource = SubmissionStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
