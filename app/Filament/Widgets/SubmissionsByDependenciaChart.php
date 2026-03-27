<?php

namespace App\Filament\Widgets;

use App\Models\Submission;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SubmissionsByDependenciaChart extends ChartWidget
{
    protected ?string $heading = 'Protocolos por Facultad / Institución';
    protected ?string $maxHeight = '300px';

    public static function canView(): bool
    {
        return false;
    }


    protected function getData(): array
    {
        $data = Submission::select('dependencia', DB::raw('count(*) as total'))
            ->whereNotNull('dependencia')
            ->groupBy('dependencia')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Cantidad',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => [
                        '#228be6', '#40c057', '#fab005', '#fa5252', '#7950f2',
                        '#15aabf', '#82c91e', '#e64980', '#fd7e14', '#4c6ef5'
                    ],
                ],
            ],
            'labels' => $data->pluck('dependencia')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
