<?php

namespace App\Filament\Resources\SubmissionResource\Pages;

use App\Filament\Resources\SubmissionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Traits\CanExtractProtocolData;

class EditSubmission extends EditRecord
{
    use CanExtractProtocolData;

    protected static string $resource = SubmissionResource::class;

    public function mount(int | string $record): void
    {
        parent::mount($record);
        
        // Auto-extraer si el resumen está vacío
        if (empty($this->record->resumen) && $this->record->protocolo_digital) {
            $this->extraerDatosProtocoloSilencioso();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $record = $this->record;
        
        // Si el estado era 'Aprobado con Modificaciones', pasarlo a 'En Revisión (Modificaciones)' o similar
        // Y establecer el plazo del presidente
        if ($record->currentStatus->nombre === 'Aprobado con Modificaciones') {
            // Buscamos el estado 'En Revisión' (o uno específico si existiera)
            $revisionStatus = \App\Models\SubmissionStatus::where('nombre', 'En Revisión')->first();
            
            if ($revisionStatus) {
                $record->update([
                    'current_status_id' => $revisionStatus->id,
                    'deadline_president_at' => now()->addDays(30),
                    'deadline_student_at' => null, // Limpiamos el plazo del investigador
                ]);

                // Notificar al presidente (coordinador del comité)
                $coordinador = $record->committee?->coordinador;
                if ($coordinador) {
                    \Filament\Notifications\Notification::make()
                        ->title('Resubida de Documentos')
                        ->body("El investigador ha resubido documentos para el protocolo '{$record->titulo}'.")
                        ->info()
                        ->sendToDatabase($coordinador);
                }
            }
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
