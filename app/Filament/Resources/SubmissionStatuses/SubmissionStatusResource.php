<?php

namespace App\Filament\Resources\SubmissionStatuses;

use App\Filament\Resources\SubmissionStatuses\Pages\CreateSubmissionStatus;
use App\Filament\Resources\SubmissionStatuses\Pages\EditSubmissionStatus;
use App\Filament\Resources\SubmissionStatuses\Pages\ListSubmissionStatuses;
use App\Filament\Resources\SubmissionStatuses\Pages\ViewSubmissionStatus;
use App\Filament\Resources\SubmissionStatuses\Schemas\SubmissionStatusForm;
use App\Filament\Resources\SubmissionStatuses\Schemas\SubmissionStatusInfolist;
use App\Filament\Resources\SubmissionStatuses\Tables\SubmissionStatusesTable;
use App\Models\SubmissionStatus;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SubmissionStatusResource extends Resource
{
    protected static ?string $model = SubmissionStatus::class;

    protected static ?string $modelLabel = 'Estado';

    protected static ?string $pluralModelLabel = 'Estados';

    protected static ?string $navigationLabel = 'Estados';

    protected static string|\UnitEnum|null $navigationGroup = 'Configuración';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bars-3-bottom-left';

    protected static ?string $recordTitleAttribute = 'nombre';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return SubmissionStatusForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SubmissionStatusInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubmissionStatusesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubmissionStatuses::route('/'),
            'create' => CreateSubmissionStatus::route('/create'),
            'view' => ViewSubmissionStatus::route('/{record}'),
            'edit' => EditSubmissionStatus::route('/{record}/edit'),
        ];
    }
}
