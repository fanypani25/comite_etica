<?php

namespace App\Filament\Resources\SubmissionStatuses\Pages;

use App\Filament\Resources\SubmissionStatuses\SubmissionStatusResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSubmissionStatus extends CreateRecord
{
    protected static string $resource = SubmissionStatusResource::class;
}
