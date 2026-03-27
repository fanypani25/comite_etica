<?php

namespace App\Filament\Resources\SubmissionResource\Pages;

use App\Filament\Resources\SubmissionResource;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateSubmission extends CreateRecord
{
    protected static string $resource = SubmissionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        // Actualizar el perfil del usuario con los datos ingresados en el formulario
        $user->update([
            'name' => $data['user_form_name'] ?? $user->name,
            'documento_identidad' => $data['user_form_documento_identidad'] ?? $user->documento_identidad,
            'institucion' => $data['user_form_institucion'] ?? $user->institucion,
            'especialidad' => $data['user_form_especialidad'] ?? $user->especialidad,
        ]);

        // Eliminar estos campos temporales para que no intenten guardarse en 'submissions'
        unset(
            $data['user_form_name'], 
            $data['user_form_documento_identidad'], 
            $data['user_form_institucion'], 
            $data['user_form_especialidad'],
            $data['user_form_email'],
            $data['user_form_tipo_usuario']
        );

        $data['user_id'] = $user->id;
        $data['current_status_id'] = 1; // 1 = Pendiente
        $data['submitted_at'] = now();

        return $data;
    }

    protected function afterCreate(): void
    {
        $solicitud = $this->record;
        $investigador = auth()->user();

        // Notificar a todos los usuarios con rol presidente (presidente)
        $presidentes = User::where('role', 'presidente')->get();

        foreach ($presidentes as $presidente) {
            Notification::make()
                ->title('Nueva Solicitud Recibida')
                ->body("El investigador **{$investigador->name}** ha enviado una nueva solicitud: **{$solicitud->titulo}**. Por favor asigne un comité.")
                ->icon('heroicon-o-document-text')
                ->iconColor('warning')
                ->actions([
                    \Filament\Actions\Action::make('ver')
                        ->label('Ver Solicitud')
                        ->url(SubmissionResource::getUrl('view', ['record' => $solicitud->id]))
                        ->button(),
                ])
                ->sendToDatabase($presidente);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
