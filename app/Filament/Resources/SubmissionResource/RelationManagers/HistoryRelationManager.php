<?php

namespace App\Filament\Resources\SubmissionResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class HistoryRelationManager extends RelationManager
{
    protected static string $relationship = 'history';

    protected static ?string $title = 'Historial de Cambios';

    protected static ?string $recordTitleAttribute = 'observaciones';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('observaciones')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->icon('heroicon-o-clock')
                    ->iconColor('#62130e'),
                
                BadgeColumn::make('status.nombre')
                    ->label('Estado')
                    ->colors([
                        'warning' => 'Pendiente',
                        'primary' => 'En Revisión',
                        'success' => 'Aprobado',
                        'info' => 'Aprobado con Modificaciones',
                        'danger' => 'Rechazado',
                    ]),
                
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->badge()
                    ->color('gray'),
                
                TextColumn::make('observaciones')
                    ->label('Observaciones')
                    ->limit(50)
                    ->wrap(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Solo vista, no creación desde aquí
            ])
            ->recordActions([
                // Solo vista
            ])
            ->defaultSort('created_at', 'desc');
    }
}
