<?php

namespace App\Filament\Resources\SubmissionStatuses\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubmissionStatusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Estado')
                    ->description('Configure el nombre y apariencia del estado')
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: En Revisión'),
                        
                        ColorPicker::make('color')
                            ->label('Color')
                            ->required()
                            ->default('#9ca3af')
                            ->helperText('Color para mostrar el badge del estado'),
                    ])->columns(2),

                Section::make('Configuración')
                    ->schema([
                        TextInput::make('orden')
                            ->label('Orden')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->helperText('Orden en que aparecerá en listados'),
                        
                        Toggle::make('es_final')
                            ->label('¿Es estado final?')
                            ->helperText('Los estados finales no permiten cambios posteriores')
                            ->default(false),
                    ])->columns(2),
            ]);
    }
}
