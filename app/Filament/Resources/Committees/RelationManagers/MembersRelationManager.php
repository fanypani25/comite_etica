<?php

namespace App\Filament\Resources\Committees\RelationManagers;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\AttachAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;

class MembersRelationManager extends RelationManager
{
    protected static string $relationship = 'members';

    protected static ?string $title = 'Miembros del Comité';

    protected static ?string $modelLabel = 'Miembro';

    protected static ?string $pluralModelLabel = 'Miembros';

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Forms\Components\Select::make('user_id')
                    ->label('Usuario')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->hiddenOn('edit'),
                
                Forms\Components\Select::make('rol')
                    ->label('Rol en el Comité')
                    ->options([
                        'Presidente' => 'Presidente (Voto)',
                        'Miembro investigador' => 'Miembro investigador (Voto)',
                        'Miembro de comunidad' => 'Miembro de comunidad (Voto)',
                        'Miembro ajeno' => 'Miembro ajeno (Voto)',
                        'Abogado' => 'Abogado (Voto)',
                        'Coordinador/Monitor' => 'Coordinador/Monitor (Sin Voto)',
                        'Secretaria/Asistente' => 'Secretaria/Asistente (Sin Voto)',
                    ])
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('pivot.rol')
                    ->label('Rol')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Presidente' => 'danger',
                        'Miembro investigador' => 'info',
                        'Coordinador/Monitor' => 'warning',
                        'Secretaria/Asistente' => 'gray',
                        default => 'primary',
                    })
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nuevo Miembro')
                    ->modalHeading('Crear y Agregar Miembro')
                    ->form([
                        Forms\Components\TextInput::make('name')
                            ->label('Nombre Completo')
                            ->required(),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique('users', 'email'),
                        Forms\Components\TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->default('password123')
                            ->required(),
                        Forms\Components\Hidden::make('role')
                            ->default('miembro_comite'),
                        Forms\Components\Select::make('rol')
                            ->label('Rol en el Comité')
                            ->options([
                                'Presidente' => 'Presidente (Voto)',
                                'Miembro investigador' => 'Miembro investigador (Voto)',
                                'Miembro de comunidad' => 'Miembro de comunidad (Voto)',
                                'Miembro ajeno' => 'Miembro ajeno (Voto)',
                                'Abogado' => 'Abogado (Voto)',
                                'Coordinador/Monitor' => 'Coordinador/Monitor (Sin Voto)',
                                'Secretaria/Asistente' => 'Secretaria/Asistente (Sin Voto)',
                            ])
                            ->required(),
                    ]),
                AttachAction::make()
                    ->label('Asociar Existente')
                    ->form(fn (AttachAction $action): array => [
                        $action->getRecordSelect(),
                        Forms\Components\Select::make('rol')
                            ->label('Rol en el Comité')
                            ->options([
                                'Presidente' => 'Presidente (Voto)',
                                'Miembro investigador' => 'Miembro investigador (Voto)',
                                'Miembro de comunidad' => 'Miembro de comunidad (Voto)',
                                'Miembro ajeno' => 'Miembro ajeno (Voto)',
                                'Abogado' => 'Abogado (Voto)',
                                'Coordinador/Monitor' => 'Coordinador/Monitor (Sin Voto)',
                                'Secretaria/Asistente' => 'Secretaria/Asistente (Sin Voto)',
                            ])
                            ->required(),
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DetachAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                ]),
            ]);
    }
}
