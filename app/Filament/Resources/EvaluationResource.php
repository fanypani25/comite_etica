<?php

namespace App\Filament\Resources;

use App\Models\Evaluation;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

use App\Filament\Resources\EvaluationResource\Pages;

class EvaluationResource extends Resource
{
    protected static ?string $model = Evaluation::class;

    protected static ?string $modelLabel = 'Evaluación';

    protected static ?string $pluralModelLabel = 'Evaluaciones';

    protected static ?string $navigationLabel = 'Mis Evaluaciones';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestión';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Proyecto a Evaluar')
                    ->schema([
                        Select::make('submission_id')
                            ->label('Proyecto')
                            ->relationship('submission', 'titulo')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->default(fn () => request()->query('submission_id'))
                            ->unique(ignoreRecord: true, modifyRuleUsing: function (\Illuminate\Validation\Rules\Unique $rule) {
                                return $rule->where('user_id', auth()->id());
                            })
                            ->validationMessages([
                                'unique' => 'Ya has realizado una evaluación para este proyecto.',
                            ])
                            ->disabled(fn ($record) => $record !== null),
                    ]),

                Section::make('Evaluación')
                    ->description('Proporciona tu análisis y recomendación')
                    ->schema([
                        Textarea::make('comentarios')
                            ->label('Comentarios y Observaciones')
                            ->required()
                            ->rows(6)
                            ->placeholder('Describe tu evaluación del proyecto, aspectos positivos, áreas de mejora, etc.')
                            ->columnSpanFull(),
                        
                        Select::make('recomendacion')
                            ->label('Recomendación')
                            ->options([
                                'Aprobar' => 'Aprobar',
                                'Aprobar con Modificaciones' => 'Aprobar con Modificaciones',
                                'Rechazar' => 'Rechazar',
                                'Requiere más información' => 'Requiere más información',
                            ])
                            ->required()
                            ->helperText('Tu recomendación profesional sobre este proyecto'),

                        TextInput::make('nro_dictamen')
                            ->label('Nro. de Evaluación')
                            ->default(fn () => Evaluation::getNextEvaluationNumber())
                            ->readOnly()
                            ->maxLength(50),

                        TextInput::make('anio_dictamen')
                            ->label('Año de la Evaluación')
                            ->numeric()
                            ->readOnly()
                            ->default(date('Y')),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('submission.titulo')
                    ->label('Proyecto')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->weight('bold'),
                
                TextColumn::make('user.name')
                    ->label('Evaluador')
                    ->searchable()
                    ->badge()
                    ->color('gray'),
                
                TextColumn::make('recomendacion')
                    ->label('Recomendación')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aprobar' => 'success',
                        'Aprobar con Modificaciones' => 'info',
                        'Rechazar' => 'danger',
                        'Requiere más información' => 'warning',
                        default => 'gray',
                    }),
                
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('nro_dictamen')
                    ->label('Nro. Evaluación')
                    ->formatStateUsing(fn ($record) => $record->nro_dictamen ? "{$record->nro_dictamen}/{$record->anio_dictamen}" : '-')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('submission_id')
                    ->label('Proyecto')
                    ->relationship('submission', 'titulo'),
                
                SelectFilter::make('recomendacion')
                    ->label('Recomendación')
                    ->options([
                        'Aprobar' => 'Aprobar',
                        'Aprobar con Modificaciones' => 'Aprobar con Modificaciones',
                        'Rechazar' => 'Rechazar',
                        'Requiere más información' => 'Requiere más información',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvaluations::route('/'),
            'create' => Pages\CreateEvaluation::route('/create'),
            'edit' => Pages\EditEvaluation::route('/{record}/edit'),
        ];
    }
}
