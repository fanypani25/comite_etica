<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class WordToPdfConverter
{
    /**
     * Path to the LibreOffice executable (soffice).
     * Tries common Windows locations automatically.
     */
    protected string $sofficePath;

    public function __construct()
    {
        $candidates = [
            'C:\\Program Files\\LibreOffice\\program\\soffice.exe',
            'C:\\Program Files (x86)\\LibreOffice\\program\\soffice.exe',
        ];

        $this->sofficePath = collect($candidates)->first(fn ($p) => file_exists($p)) ?? 'soffice';
    }

    public function getSofficePath(): string
    {
        return $this->sofficePath;
    }

    /**
     * Check if LibreOffice is available on this system.
     */
    public function isAvailable(): bool
    {
        if (@file_exists($this->sofficePath)) return true;

        exec('"' . $this->sofficePath . '" --version 2>&1', $output, $code);
        return $code === 0;
    }

    /**
     * Convert a file stored in Laravel's public disk to PDF.
     * Returns the new relative path (from storage/app/public) or null on failure.
     */
    public function convertStorageFile(string $relativePath): ?string
    {
        $absoluteInput  = storage_path('app/public/' . $relativePath);
        $outputDir      = dirname($absoluteInput);
        $baseName       = pathinfo($absoluteInput, PATHINFO_FILENAME);
        $absoluteOutput = $outputDir . DIRECTORY_SEPARATOR . $baseName . '.pdf';

        if (!file_exists($absoluteInput)) {
            Log::warning("[WordToPdf] Source file not found: {$absoluteInput}");
            return null;
        }

        $cmd = sprintf(
            '"%s" --headless --convert-to pdf --outdir "%s" "%s" 2>&1',
            $this->sofficePath,
            $outputDir,
            $absoluteInput
        );

        exec($cmd, $output, $exitCode);

        if ($exitCode !== 0 || !file_exists($absoluteOutput)) {
            Log::error("[WordToPdf] Conversion failed for {$absoluteInput}. Exit: {$exitCode}. Output: " . implode(' ', $output));
            return null;
        }

        // Delete the original Word file
        @unlink($absoluteInput);

        // Return relative path for the database
        return str_replace('/', '\\', ltrim(str_replace(storage_path('app/public'), '', $absoluteOutput), '/\\'));
    }

    /**
     * Convert an arbitrary absolute file path to PDF.
     * Returns absolute path of the generated PDF, or null on failure.
     */
    public function convertAbsolute(string $absoluteInput): ?string
    {
        $outputDir      = dirname($absoluteInput);
        $baseName       = pathinfo($absoluteInput, PATHINFO_FILENAME);
        $absoluteOutput = $outputDir . DIRECTORY_SEPARATOR . $baseName . '.pdf';

        $cmd = sprintf(
            '"%s" --headless --convert-to pdf --outdir "%s" "%s" 2>&1',
            $this->sofficePath,
            $outputDir,
            $absoluteInput
        );

        exec($cmd, $output, $exitCode);

        if ($exitCode !== 0 || !file_exists($absoluteOutput)) {
            Log::error("[WordToPdf] Conversion failed for {$absoluteInput}");
            return null;
        }

        return $absoluteOutput;
    }
}
