<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Services\WordToPdfConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProtocolDownloadController extends Controller
{
    public function download(Submission $submission, WordToPdfConverter $converter, Request $request)
    {
        // Only publicly accessible for approved submissions (status 3)
        if ($submission->current_status_id != 3) {
            abort(403);
        }

        $type = $request->get('type', 'protocolo');
        
        if ($type === 'dictamen') {
            $filePath = $submission->dictamen_pdf_path;
            $fileName = 'dictamen_' . $submission->dictamen_number . '_' . $submission->dictamen_year . '.pdf';
        } else {
            $filePath = $submission->archivo_trabajo ?: $submission->protocolo_digital;
            $fileName = 'protocolo_' . $submission->id . '.pdf';
        }

        if (!$filePath) {
            abort(404, 'No hay archivo disponible.');
        }

        $absolutePath = storage_path('app/public/' . $filePath);

        if (!file_exists($absolutePath)) {
            abort(404, 'Archivo no encontrado en el servidor.');
        }

        $ext = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));

        // If already a PDF, serve directly (inline for better UX)
        if ($ext === 'pdf') {
            return response()->file($absolutePath, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            ]);
        }

        // If Word file and LibreOffice is available, convert on the fly
        if (in_array($ext, ['doc', 'docx']) && $converter->isAvailable()) {
            $tempDir   = sys_get_temp_dir();
            $tempInput = $tempDir . DIRECTORY_SEPARATOR . 'conv_' . $submission->id . '_' . time() . '.' . $ext;
            
            copy($absolutePath, $tempInput);

            $cmd = sprintf(
                '"%s" --headless --convert-to pdf --outdir "%s" "%s" 2>&1',
                $converter->getSofficePath(),
                $tempDir,
                $tempInput
            );

            exec($cmd, $output, $exitCode);

            $generatedPdf = $tempDir . DIRECTORY_SEPARATOR . pathinfo($tempInput, PATHINFO_FILENAME) . '.pdf';

            @unlink($tempInput);

            if ($exitCode === 0 && file_exists($generatedPdf)) {
                return response()->file($generatedPdf, [
                    'Content-Type'        => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                ])->deleteFileAfterSend(true);
            }
        }

        // Fallback: serve the original file if conversion failed or LibreOffice is missing
        return response()->file($absolutePath, [
            'Content-Disposition' => 'attachment; filename="' . basename($absolutePath) . '"',
        ]);
    }
}
