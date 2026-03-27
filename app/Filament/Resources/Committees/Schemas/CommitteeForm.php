<?php

namespace App\Filament\Resources\Committees\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\CheckboxList;
use Filament\Schemas\Schema;
use App\Models\User;

class CommitteeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Comité')
                    ->description('Datos básicos del comité de ética')
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre del Comité')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: Comité de Ética en Investigación'),
                        
                        Textarea::make('descripcion')
                            ->label('Descripción')
                            ->rows(3)
                            ->placeholder('Describe el alcance y propósito del comité')
                            ->columnSpanFull(),
                    ]),

                Section::make('Coordinación')
                    ->description('Define quién coordina este comité')
                    ->schema([
                        Select::make('coordinador_id')
                            ->label('Coordinador')
                            ->relationship('coordinador', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('El coordinador puede gestionar los miembros'),
                        
                        Toggle::make('activo')
                            ->label('Comité Activo')
                            ->default(true)
                            ->helperText('Solo comités activos pueden recibir asignaciones'),
                    ])->columns(2),
            ]);
    }
}
