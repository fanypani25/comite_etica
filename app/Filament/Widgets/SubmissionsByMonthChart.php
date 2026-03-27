<?php

namespace App\Filament\Widgets;

use App\Models\Submission;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Facades\DB;

class SubmissionsByMonthChart extends ChartWidget
{
    protected ?string $heading = 'Ingreso Mensual (Último Año)';
    protected ?string $maxHeight = '300px';

    public static function canView(): bool
    {
        return false;
    }


    protected function getData(): array
    {
        // Simple manual trend calculation to avoid extra dependencies if Trend is not installed
        $data = Submission::select(
            DB::raw('count(*) as total'),
            DB::raw("DATE_FORMAT(submitted_at, '%Y-%m') as month")
        )
        ->where('submitted_at', '>=', now()->subYear())
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Protocolos Ingresados',
                    'data' => $data->pluck('total')->toArray(),
                    'fill' => 'start',
                    'borderColor' => '#8b454e',
                    'backgroundColor' => 'rgba(139, 69, 78, 0.1)',
                ],
            ],
            'labels' => $data->pluck('month')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
