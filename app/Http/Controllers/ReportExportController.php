<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\CellAlignment;

require_once app_path('Libraries/fpdf.php');

if (!defined('FPDF_FONTPATH')) {
    define('FPDF_FONTPATH', app_path('Libraries/font/'));
}

class ReportExportController extends Controller

{
    public function export(Request $request)
    {
        $formato = $request->get('formato', 'pdf');
        $desde = $request->get('desde');
        $hasta = $request->get('hasta');
        $estados = $request->get('estados', []);
        $campos = $request->get('campos', ['id', 'titulo', 'status']);
        
        // New Filters
        $area_estudio = $request->get('area_estudio');
        $dependencia = $request->get('dependencia');
        $postgrado = $request->get('postgrado');

        $query = Submission::with(['user', 'currentStatus']);

        if ($desde) {
            $query->whereDate('submitted_at', '>=', $desde);
        }
        if ($hasta) {
            $query->whereDate('submitted_at', '<=', $hasta);
        }
        if (!empty($estados)) {
            $query->whereIn('current_status_id', $estados);
        }
        
        if ($area_estudio) {
            $query->where('area_estudio', $area_estudio);
        }
        if ($dependencia) {
            $query->where('dependencia', $dependencia);
        }
        if ($postgrado) {
            $query->where('postgrado', $postgrado);
        }

        $submissions = $query->orderBy('submitted_at', 'desc')->get();

        if ($formato === 'excel') {
            return $this->exportExcel($submissions, $campos);
        }

        return $this->exportPdf($submissions, $campos, $desde, $hasta);
    }

    protected function exportPdf($submissions, $campos, $desde, $hasta)
    {
        $numCols = count($campos);
        $pdf = new \FPDF('L', 'mm', 'A4');
        $pdf->SetAutoPageBreak(true, 10);
        $pdf->SetMargins(5, 10, 5); // Narrow margins to maximize table space
        $pdf->AddPage();
        
        // B&W color palette
        $black  = [0, 0, 0];
        $darkgray = [60, 60, 60];

        // Header with logo (logo keeps its color)
        if (file_exists(public_path('images/logo.png'))) {
            $pdf->Image(public_path('images/logo.png'), 5, 10, 18);
        }
        
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->SetTextColor($black[0], $black[1], $black[2]);
        $pdf->Cell(0, 8, utf8_decode('REPORTE DE SOLICITUDES'), 0, 1, 'C');
        
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor($darkgray[0], $darkgray[1], $darkgray[2]);
        $pdf->Cell(0, 4, utf8_decode('Comité de Ética en la Investigación - UNCA'), 0, 1, 'C');
        $pdf->Cell(0, 4, utf8_decode('Generado el: ' . now()->format('d/m/Y H:i')), 0, 1, 'C');
        
        if ($desde || $hasta) {
            $filtro = "Filtros: ";
            if ($desde) $filtro .= "Desde " . \Carbon\Carbon::parse($desde)->format('d/m/Y') . " ";
            if ($hasta) $filtro .= "Hasta " . \Carbon\Carbon::parse($hasta)->format('d/m/Y');
            $pdf->SetFont('Arial', 'I', 8);
            $pdf->Cell(0, 8, utf8_decode($filtro), 0, 1, 'L');
        } else {
            $pdf->Ln(6);
        }

        // Available width with 5mm margins on A4 Landscape (297mm)
        $maxWidth = 287;

        // Column definitions with proportional weights
        $columnMap = [
            'id'              => ['label' => 'ID',           'weight' => 3],
            'titulo'          => ['label' => 'Titulo',       'weight' => 22],
            'investigador'    => ['label' => 'Investigador', 'weight' => 10],
            'tutor'           => ['label' => 'Tutor',        'weight' => 10],
            'area_estudio'    => ['label' => 'Area',         'weight' => 8],
            'financiamiento'  => ['label' => 'Financ.',      'weight' => 6],
            'dependencia'     => ['label' => 'Facultad',     'weight' => 12],
            'postgrado'       => ['label' => 'Carrera',      'weight' => 10],
            'submitted_at'    => ['label' => 'Ingreso',      'weight' => 7],
            'status'          => ['label' => 'Estado',       'weight' => 10],
        ];

        // Filter by selected fields
        $selectedColumns = [];
        $totalWeight = 0;
        foreach ($campos as $campo) {
            if (isset($columnMap[$campo])) {
                $selectedColumns[$campo] = $columnMap[$campo];
                $totalWeight += $columnMap[$campo]['weight'];
            }
        }

        // Calculate pixel widths proportionally
        foreach ($selectedColumns as $campo => &$col) {
            $col['width'] = round(($col['weight'] / $totalWeight) * $maxWidth, 1);
        }
        unset($col);

        // Adaptive font sizes based on how many columns are selected
        $headerFontSize = $numCols > 7 ? 7 : ($numCols > 5 ? 8 : 9);
        $dataFontSize   = $numCols > 7 ? 6 : ($numCols > 5 ? 7 : 8);
        $rowHeight       = $numCols > 7 ? 6 : 7;

        // ─── Draw table header ───
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetTextColor($black[0], $black[1], $black[2]);
        $pdf->SetDrawColor(207, 207, 207); // Light gray border #cfcfcf
        $pdf->SetFont('Arial', 'B', $headerFontSize);

        foreach ($selectedColumns as $col) {
            $pdf->Cell($col['width'], 8, utf8_decode($col['label']), 1, 0, 'C', true);
        }
        $pdf->Ln();

        // ─── Draw data rows ───
        $pdf->SetTextColor($darkgray[0], $darkgray[1], $darkgray[2]);
        $pdf->SetFont('Arial', '', $dataFontSize);
        $pdf->SetDrawColor(207, 207, 207);
        
        $fill = false;
        foreach ($submissions as $sub) {
            // Check if need new page
            if ($pdf->GetY() + $rowHeight > 200) {
                $pdf->AddPage();
                // Re-draw header on new page
                $pdf->SetFillColor(255, 255, 255);
                $pdf->SetTextColor($black[0], $black[1], $black[2]);
                $pdf->SetDrawColor(207, 207, 207);
                $pdf->SetFont('Arial', 'B', $headerFontSize);
                foreach ($selectedColumns as $col) {
                    $pdf->Cell($col['width'], 8, utf8_decode($col['label']), 1, 0, 'C', true);
                }
                $pdf->Ln();
                $pdf->SetTextColor($darkgray[0], $darkgray[1], $darkgray[2]);
                $pdf->SetFont('Arial', '', $dataFontSize);
                $pdf->SetDrawColor(207, 207, 207);
                $fill = false;
            }

            $pdf->SetFillColor(255, 255, 255);
            foreach ($selectedColumns as $campo => $col) {
                $val = match($campo) {
                    'id'              => (string)$sub->id,
                    'titulo'          => $sub->titulo ?? '',
                    'investigador'    => $sub->user?->name ?? 'N/A',
                    'tutor'           => $sub->tutor ?? '-',
                    'area_estudio'    => $sub->area_estudio ?? '-',
                    'financiamiento'  => $sub->financiamiento ?? '-',
                    'dependencia'     => $sub->dependencia ?? '-',
                    'postgrado'       => $sub->postgrado ?? '-',
                    'submitted_at'    => $sub->submitted_at?->format('d/m/Y') ?? '-',
                    'status'          => $sub->currentStatus?->nombre ?? 'N/A',
                    default           => '',
                };

                // Precise truncation: use GetStringWidth to fit text within cell
                $cellPadding = 1.5; // 1.5mm padding
                $availableWidth = $col['width'] - ($cellPadding * 2);
                $displayVal = utf8_decode($val);
                
                if ($pdf->GetStringWidth($displayVal) > $availableWidth) {
                    // Truncate character by character until it fits
                    $truncated = '';
                    $ellipsis = '...';
                    $ellipsisWidth = $pdf->GetStringWidth($ellipsis);
                    $maxTextWidth = $availableWidth - $ellipsisWidth;
                    
                    for ($i = 0; $i < mb_strlen($val); $i++) {
                        $char = utf8_decode(mb_substr($val, $i, 1));
                        if ($pdf->GetStringWidth($truncated . $char) > $maxTextWidth) {
                            break;
                        }
                        $truncated .= $char;
                    }
                    $displayVal = $truncated . $ellipsis;
                }

                $pdf->Cell($col['width'], $rowHeight, $displayVal, 1, 0, 'L', $fill);
            }
            $pdf->Ln();
            $fill = !$fill;
        }

        // Footer: record count
        $pdf->Ln(3);
        $pdf->SetFont('Arial', 'I', 7);
        $pdf->SetTextColor(130, 130, 130);
        $pdf->Cell(0, 5, utf8_decode('Total de registros: ' . count($submissions)), 0, 1, 'L');

        $pdf->Output('D', 'reporte_solicitudes_' . date('Ymd_His') . '.pdf');
        exit;
    }

    protected function exportExcel($submissions, $campos)
    {
        $filename = "reporte_solicitudes_" . date('Ymd_His') . ".xlsx";
        $filePath = storage_path('app/public/' . $filename);

        $writer = new Writer();
        $writer->openToFile($filePath);

        $sheet = $writer->getCurrentSheet();
        $sheet->setName('Reporte');

        // Column config: label + width
        $columnMap = [
            'id'              => ['label' => 'ID',                     'width' => 8],
            'titulo'          => ['label' => 'Título del Protocolo',   'width' => 55],
            'investigador'    => ['label' => 'Investigador',           'width' => 25],
            'tutor'           => ['label' => 'Tutor',                  'width' => 25],
            'area_estudio'    => ['label' => 'Área de Estudio',        'width' => 22],
            'financiamiento'  => ['label' => 'Financiamiento',         'width' => 18],
            'dependencia'     => ['label' => 'Facultad / Institución', 'width' => 35],
            'postgrado'       => ['label' => 'Carrera / Programa',     'width' => 28],
            'submitted_at'    => ['label' => 'Fecha de Ingreso',       'width' => 16],
            'status'          => ['label' => 'Estado Actual',          'width' => 25],
        ];

        // Set column widths
        $colIndex = 1;
        foreach ($campos as $campo) {
            if (isset($columnMap[$campo])) {
                $sheet->setColumnWidth($columnMap[$campo]['width'], $colIndex);
                $colIndex++;
            }
        }

        // ─── Title Row ───
        $titleStyle = (new Style())
            ->setFontBold()
            ->setFontSize(14)
            ->setFontColor('8b454e')
            ->setCellAlignment(CellAlignment::LEFT);

        $titleCells = [Cell::fromValue('REPORTE DE SOLICITUDES - Comité de Ética en la Investigación UNCA', $titleStyle)];
        $writer->addRow(new Row($titleCells));

        // ─── Subtitle Row ───
        $subtitleStyle = (new Style())
            ->setFontSize(10)
            ->setFontColor('666666')
            ->setCellAlignment(CellAlignment::LEFT);

        $subtitleCells = [Cell::fromValue('Generado el: ' . now()->format('d/m/Y H:i') . '  |  Total de registros: ' . count($submissions), $subtitleStyle)];
        $writer->addRow(new Row($subtitleCells));

        // ─── Empty separator row ───
        $writer->addRow(new Row([Cell::fromValue('')]));

        // ─── Header Row ───
        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor('8b454e')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setShouldWrapText(true);

        $headerCells = [];
        foreach ($campos as $campo) {
            if (isset($columnMap[$campo])) {
                $headerCells[] = Cell::fromValue($columnMap[$campo]['label'], $headerStyle);
            }
        }
        $writer->addRow(new Row($headerCells));

        // ─── Data Rows with alternating colors ───
        $dataStyle = (new Style())
            ->setFontSize(10)
            ->setCellAlignment(CellAlignment::LEFT);

        $altStyle = (new Style())
            ->setFontSize(10)
            ->setCellAlignment(CellAlignment::LEFT)
            ->setBackgroundColor('f5f5f5');

        $rowIndex = 0;
        foreach ($submissions as $sub) {
            $rowCells = [];
            $style = ($rowIndex % 2 === 0) ? $dataStyle : $altStyle;

            foreach ($campos as $campo) {
                if (!isset($columnMap[$campo])) continue;
                $val = match($campo) {
                    'id'              => $sub->id,
                    'titulo'          => $sub->titulo,
                    'investigador'    => $sub->user?->name ?? 'N/A',
                    'tutor'           => $sub->tutor ?? 'N/A',
                    'area_estudio'    => $sub->area_estudio ?? 'N/A',
                    'financiamiento'  => $sub->financiamiento ?? 'N/A',
                    'dependencia'     => $sub->dependencia ?? '-',
                    'postgrado'       => $sub->postgrado ?? '-',
                    'submitted_at'    => $sub->submitted_at?->format('d/m/Y') ?? '-',
                    'status'          => $sub->currentStatus?->nombre ?? 'N/A',
                    default           => '',
                };
                $rowCells[] = Cell::fromValue($val, $style);
            }
            $writer->addRow(new Row($rowCells));
            $rowIndex++;
        }

        $writer->close();

        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    public function chartData()
    {
        // 1. By Status
        $statusData = Submission::select('current_status_id', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('current_status_id')
            ->get();
        $statuses = \App\Models\SubmissionStatus::pluck('nombre', 'id')->toArray();
        $statusLabels = [];
        $statusCounts = [];
        foreach ($statusData as $item) {
            $statusLabels[] = $statuses[$item->current_status_id] ?? 'Desconocido';
            $statusCounts[] = $item->total;
        }

        // 2. By Month
        $monthData = Submission::select(
            \Illuminate\Support\Facades\DB::raw('count(*) as total'),
            \Illuminate\Support\Facades\DB::raw("DATE_FORMAT(submitted_at, '%Y-%m') as month")
        )
        ->where('submitted_at', '>=', now()->subYear())
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // 3. By Dependencia
        $depData = Submission::select('dependencia', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->whereNotNull('dependencia')
            ->groupBy('dependencia')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'status' => [
                'labels' => $statusLabels,
                'data' => $statusCounts,
            ],
            'monthly' => [
                'labels' => $monthData->pluck('month')->toArray(),
                'data' => $monthData->pluck('total')->toArray(),
            ],
            'dependencia' => [
                'labels' => $depData->pluck('dependencia')->toArray(),
                'data' => $depData->pluck('total')->toArray(),
            ],
        ]);
    }
}
