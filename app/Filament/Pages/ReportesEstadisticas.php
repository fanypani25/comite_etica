<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components\Grid;


class ReportesEstadisticas extends Page
{
    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-chart-bar';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Administración';
    }

    public function getTitle(): string
    {
        return 'Reportes y Estadísticas';
    }

    protected string $view = 'filament.pages.reportes-estadisticas';

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user && ($user->hasRole('presidente') || $user->role === 'presidente');
    }



    protected function getHeaderWidgets(): array
    {
        return [];
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('generar_reporte')
                ->label('Generar Reporte')
                ->icon('heroicon-o-document-arrow-down')
                ->color('primary')
                ->form([
                    \Filament\Forms\Components\Select::make('formato')
                        ->label('Formato de Salida')
                        ->options([
                            'pdf' => 'PDF (Descarga Directa)',
                            'excel' => 'Excel (.xlsx)',
                        ])

                        ->default('pdf')
                        ->required(),
                    \Filament\Schemas\Components\Grid::make(3)
                        ->schema([
                            \Filament\Forms\Components\DatePicker::make('desde')
                                ->label('Fecha Desde'),
                            \Filament\Forms\Components\DatePicker::make('hasta')
                                ->label('Fecha Hasta'),
                            \Filament\Forms\Components\Select::make('estados')
                                ->label('Filtrar por Estados')
                                ->multiple()
                                ->options(\App\Models\SubmissionStatus::pluck('nombre', 'id'))
                                ->preload(),
                            \Filament\Forms\Components\Select::make('area_estudio')
                                ->label('Área de Estudio')
                                ->options(\App\Models\Submission::whereNotNull('area_estudio')->distinct()->pluck('area_estudio', 'area_estudio'))
                                ->searchable(),
                            \Filament\Forms\Components\Select::make('dependencia')
                                ->label('Facultad / Institución')
                                ->options(\App\Models\Submission::whereNotNull('dependencia')->distinct()->pluck('dependencia', 'dependencia'))
                                ->searchable(),
                            \Filament\Forms\Components\Select::make('postgrado')
                                ->label('Carrera / Programa')
                                ->options(\App\Models\Submission::whereNotNull('postgrado')->distinct()->pluck('postgrado', 'postgrado'))
                                ->searchable(),
                        ]),

                    \Filament\Forms\Components\CheckboxList::make('campos')
                        ->label('Campos a Incluir')
                        ->options([
                            'id' => 'ID',
                            'titulo' => 'Título del Protocolo',
                            'investigador' => 'Investigador',
                            'tutor' => 'Tutor',
                            'area_estudio' => 'Área de Estudio',
                            'financiamiento' => 'Financiamiento',
                            'dependencia' => 'Facultad / Institución',
                            'postgrado' => 'Carrera / Programa',
                            'submitted_at' => 'Fecha de Ingreso',
                            'status' => 'Estado Actual',
                        ])
                        ->default(['id', 'titulo', 'investigador', 'status'])
                        ->required()
                        ->columns(['default' => 3]),

                ])
                ->modalSubmitActionLabel('Generar')
                ->action(function (array $data) {
                    $url = route('admin.reportes.export', $data, false);
                    $escapedUrl = addslashes($url);
                    $this->js("window.open(\"{$escapedUrl}\", \"_blank\")");
                }),

        ];
    }
}


