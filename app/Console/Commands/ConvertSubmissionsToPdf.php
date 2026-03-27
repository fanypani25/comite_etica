<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Submission;
use App\Services\WordToPdfConverter;

class ConvertSubmissionsToPdf extends Command
{
    protected $signature   = 'submissions:convert-to-pdf {--force : Re-convert even if a PDF already exists}';
    protected $description = 'Convert all uploaded Word protocol files to PDF using LibreOffice.';

    public function handle(WordToPdfConverter $converter): int
    {
        if (!$converter->isAvailable()) {
            $this->error('LibreOffice (soffice) no encontrado. Instálalo desde https://www.libreoffice.org/download/');
            return self::FAILURE;
        }

        $wordExtensions = ['doc', 'docx'];

        $submissions = Submission::whereNotNull('archivo_trabajo')
            ->orWhereNotNull('protocolo_digital')
            ->get();

        $total = 0;
        $converted = 0;
        $failed = 0;

        foreach ($submissions as $submission) {
            foreach (['archivo_trabajo', 'protocolo_digital'] as $field) {
                $path = $submission->$field;
                if (!$path) continue;

                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                if (!in_array($ext, $wordExtensions)) continue;

                $total++;
                $this->line("Convirtiendo: {$path}");

                $pdfPath = $converter->convertStorageFile($path);

                if ($pdfPath) {
                    $submission->update([$field => $pdfPath]);
                    $this->info("  ✓ Guardado como: {$pdfPath}");
                    $converted++;
                } else {
                    $this->warn("  ✗ Falló: {$path}");
                    $failed++;
                }
            }
        }

        $this->newLine();
        $this->table(
            ['Total', 'Convertidos', 'Fallidos'],
            [[$total, $converted, $failed]]
        );

        return self::SUCCESS;
    }
}
