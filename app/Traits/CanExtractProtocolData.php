<?php

namespace App\Traits;

use Filament\Notifications\Notification;
use Smalot\PdfParser\Parser;
use ZipArchive;

trait CanExtractProtocolData
{
    protected function extraerDatosProtocoloSilencioso(): void
    {
        $record = $this->record;
        
        if (!$record || !$record->protocolo_digital) return;

        $filePath = storage_path('app/' . $record->protocolo_digital);
        if (!file_exists($filePath)) {
            $filePath = storage_path('app/public/' . $record->protocolo_digital);
        }

        if (!file_exists($filePath)) return;

        try {
            $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            
            if (!in_array($extension, ['pdf', 'docx'])) return;

            $text = '';
            if ($extension === 'pdf') {
                $parser = new Parser();
                $pdf = $parser->parseFile($filePath);
                $text = $pdf->getText();
            } elseif ($extension === 'docx') {
                $zip = new ZipArchive;
                if ($zip->open($filePath) === true) {
                    if (($index = $zip->locateName('word/document.xml')) !== false) {
                        $data = $zip->getFromIndex($index);
                        $data = str_replace('</w:p>', "\n", $data);
                        $text = strip_tags($data);
                    }
                    $zip->close();
                }
            }

            if (empty(trim($text))) return;

            $sections = [
                'resumen' => ['RESUMEN', 'ABSTRACT'],
                'introduccion' => ['INTRODUCCIÓN', 'INTRODUCCION'],
                'objetivos' => ['OBJETIVOS', 'OBJETIVO GENERAL'],
                'metodologia' => ['METODOLOGÍA', 'METODOLOGIA', 'MATERIAL Y MÉTODOS'],
                'riesgos' => ['RIESGOS'],
                'beneficios' => ['BENEFICIOS'],
                'bibliografia' => ['BIBLIOGRAFÍA', 'BIBLIOGRAFIA', 'REFERENCIAS'],
            ];

            $updates = [];
            $lowercaseText = mb_strtolower($text);

            foreach ($sections as $field => $keywords) {
                // Solo extraer si el campo está vacío actualmente
                if (!empty($record->$field)) continue;

                $startPos = false;
                foreach ($keywords as $keyword) {
                    $pos = mb_strpos($lowercaseText, mb_strtolower($keyword));
                    if ($pos !== false) {
                        $startPos = $pos + mb_strlen($keyword);
                        break;
                    }
                }

                if ($startPos !== false) {
                    $endPos = mb_strlen($text);
                    foreach ($sections as $otherKeywords) {
                        foreach ($otherKeywords as $otherKeyword) {
                            $oPos = mb_strpos($lowercaseText, mb_strtolower($otherKeyword), $startPos);
                            if ($oPos !== false && $oPos < $endPos) {
                                $endPos = $oPos;
                            }
                        }
                    }

                    $extractedContent = trim(mb_substr($text, $startPos, $endPos - $startPos));
                    $extractedContent = preg_replace('/^[:\s\n\r]+/', '', $extractedContent);
                    
                    if (!empty($extractedContent)) {
                        $updates[$field] = mb_substr($extractedContent, 0, 5000);
                    }
                }
            }

            if (!empty($updates)) {
                $record->update($updates);
                
                // Si estamos en una página de Filament con formulario, refrescamos los datos
                if (method_exists($this, 'refreshFormData')) {
                    $this->refreshFormData(array_keys($sections));
                } elseif (method_exists($this, 'fillForm')) {
                    // Para páginas de Edición usualmente es fillForm o simplemente refrescar el model
                    $this->fillForm();
                }
                
                Notification::make()
                    ->title('Datos Extraídos Automáticamente')
                    ->body('Se han autocompletado algunos campos leyendo el protocolo subido. Por favor, verifíquelos.')
                    ->success()
                    ->send();
            }

        } catch (\Exception $e) {
            // Falla silenciosamente
        }
    }
}
