<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                TextColumn::make('email')
                    ->label('Correo Electrónico')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-envelope'),
                
                BadgeColumn::make('role')
                    ->label('Rol')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'presidente' => 'presidente',
                        'investigador' => 'Investigador',
                        'miembro_comite' => 'Miembro de Comité',
                        default => $state,
                    })
                    ->colors([
                        'danger' => 'presidente',
                        'success' => 'investigador',
                        'info' => 'miembro_comite',
                    ]),
                
                TextColumn::make('institucion')
                    ->label('Institución')
                    ->searchable()
                    ->toggleable(),
                
                TextColumn::make('especialidad')
                    ->label('Especialidad')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(),
                
                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Rol')
                    ->options([
                        'presidente' => 'presidente',
                        'investigador' => 'Investigador',
                        'miembro_comite' => 'Miembro de Comité',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
