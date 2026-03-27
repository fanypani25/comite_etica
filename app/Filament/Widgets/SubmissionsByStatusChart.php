<?php

namespace App\Filament\Widgets;

use App\Models\Submission;
use App\Models\SubmissionStatus;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SubmissionsByStatusChart extends ChartWidget
{
    protected ?string $heading = 'Protocolos por Estado';
    protected ?string $maxHeight = '300px';

    public static function canView(): bool
    {
        return false;
    }


    protected function getData(): array
    {
        $data = Submission::select('current_status_id', DB::raw('count(*) as total'))
            ->groupBy('current_status_id')
            ->get();

        $statuses = SubmissionStatus::pluck('nombre', 'id')->toArray();

        $labels = [];
        $counts = [];
        $colors = [];

        $colorMap = [
            'Pendiente' => '#fab005',
            'En Revisión' => '#228be6',
            'Aprobado' => '#40c057',
            'Aprobado con Modificaciones' => '#7950f2',
            'No Aprobado' => '#fa5252',
            'No Aplica' => '#868e96',
        ];

        foreach ($data as $item) {
            $name = $statuses[$item->current_status_id] ?? 'Desconocido';
            $labels[] = $name;
            $counts[] = $item->total;
            $colors[] = $colorMap[$name] ?? '#ced4da';
        }

        return [
            'datasets' => [
                [
                    'label' => 'Protocolos',
                    'data' => $counts,
                    'backgroundColor' => $colors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
