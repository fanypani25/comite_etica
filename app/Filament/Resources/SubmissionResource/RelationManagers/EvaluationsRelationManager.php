<?php

namespace App\Filament\Resources\SubmissionResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms;
use Filament\Forms\Form;

class EvaluationsRelationManager extends RelationManager
{
    protected static string $relationship = 'evaluations';

    protected static ?string $title = 'Evaluaciones del Comité';

    protected static ?string $recordTitleAttribute = 'comentarios';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('comentarios')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Evaluador')
                    ->searchable()
                    ->badge()
                    ->color('gray')
                    ->icon('heroicon-o-user'),
                
                BadgeColumn::make('recomendacion')
                    ->label('Recomendación')
                    ->colors([
                        'success' => 'Aprobar',
                        'info' => 'Aprobar con Modificaciones',
                        'danger' => 'Rechazar',
                        'warning' => 'Requiere más información',
                    ]),
                
                TextColumn::make('comentarios')
                    ->label('Comentarios')
                    ->limit(60)
                    ->wrap()
                    ->searchable(),
                
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Las evaluaciones se crean desde el recurso Evaluation
            ])
            ->recordActions([
                // Tables\Actions\ViewAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
