<?php

namespace App\Observers;

use App\Models\Submission;
use App\Models\SubmissionHistory;
use App\Models\User;
use App\Notifications\SubmissionNotification;
use App\Services\WordToPdfConverter;

class SubmissionObserver
{
    /**
     * Handle the Submission "creating" event.
     */
    public function creating(Submission $submission): void
    {
        // Default to Pendiente if no status
        if (!$submission->current_status_id) {
            $submission->current_status_id = 1;
        }
    }

    /**
     * Handle the Submission "created" event.
     */
    public function created(Submission $submission): void
    {
        // Log history on creation
        if ($submission->current_status_id) {
            SubmissionHistory::create([
                'submission_id' => $submission->id,
                'status_id'     => $submission->current_status_id,
                'user_id'       => auth()->id() ?? $submission->user_id,
                'observaciones' => 'Proyecto creado',
                'created_at'    => now(),
            ]);
        }

        // Notify Organizers about the new submission
        $organizers = User::where('role', 'presidente')->get();
        foreach ($organizers as $organizer) {
            $organizer->notify(new SubmissionNotification(
                title: 'Nueva Solicitud Recibida',
                body: "El investigador {$submission->user->name} ha enviado una nueva solicitud: {$submission->titulo}.",
                icon: 'heroicon-o-document-text',
                iconColor: 'warning',
                url: "/admin/submissions/{$submission->id}",
            ));
        }
    }

    /**
     * Handle the Submission "updating" event.
     */
    public function updating(Submission $submission): void
    {
        // If assigned a committee for the first time, set deadline and status
        if ($submission->isDirty('committee_id') && $submission->committee_id) {
            if (!$submission->deadline_committee_at) {
                $submission->deadline_committee_at = now()->addDays(90);
            }
            if ($submission->current_status_id == 1) { // If Pendiente
                $submission->current_status_id = 2; // En Revisión
            }
        }
    }

    /**
     * Handle the Submission "updated" event.
     */
    public function updated(Submission $submission): void
    {
        // 1. Log History on status change
        if ($submission->wasChanged('current_status_id')) {
            SubmissionHistory::create([
                'submission_id' => $submission->id,
                'status_id'     => $submission->current_status_id,
                'user_id'       => auth()->id() ?? $submission->user_id,
                'observaciones' => 'Estado actualizado',
                'created_at'    => now(),
            ]);

            // Notify researcher on Final Verdict
            if ($submission->currentStatus?->es_final) {
                $submission->user->notify(new SubmissionNotification(
                    title: 'Veredicto Disponible',
                    body: "Tu proyecto '{$submission->titulo}' ha recibido un veredicto: {$submission->currentStatus->nombre}.",
                    icon: 'heroicon-o-document-check',
                    iconColor: 'info',
                    url: "/admin/submissions/{$submission->id}",
                ));
            }
        }

        // 2. Notify Committee Members on Committee Assignment
        if ($submission->wasChanged('committee_id') && $submission->committee_id && !$submission->getOriginal('committee_id')) {
            $committee = $submission->committee;
            if ($committee) {
                $usersToNotify = collect([$committee->coordinador])
                    ->merge($committee->members)
                    ->filter()
                    ->unique('id');

                foreach ($usersToNotify as $user) {
                    $user->notify(new SubmissionNotification(
                        title: 'Nuevo Protocolo Asignado',
                        body: "El protocolo '{$submission->titulo}' ha sido asignado a su comité.",
                        icon: 'heroicon-o-users',
                        iconColor: 'info',
                        url: "/admin/submissions/{$submission->id}",
                    ));
                }
            }
        }

        // 3. Notify Committee if researcher updates the protocol content
        $relevantChanges = collect($submission->getChanges())->except([
            'committee_id', 'current_status_id', 'updated_at', 'dictamen_number',
            'dictamen_year', 'dictamen_verdict', 'dictamen_issued_at',
            'deadline_committee_at', 'deadline_student_at', 'deadline_president_at'
        ])->isNotEmpty();

        $currentUser = auth()->user();

        if ($submission->committee_id && $relevantChanges && $currentUser && !$currentUser->hasRole('presidente')) {
            $committee = $submission->committee;
            if ($committee) {
                $usersToNotify = collect([$committee->coordinador])
                    ->merge($committee->members)
                    ->filter()
                    ->unique('id');

                foreach ($usersToNotify as $user) {
                    $user->notify(new SubmissionNotification(
                        title: 'Protocolo Actualizado',
                        body: "El investigador ha realizado cambios en el protocolo '{$submission->titulo}'.",
                        icon: 'heroicon-o-pencil-square',
                        iconColor: 'warning',
                        url: "/admin/submissions/{$submission->id}",
                    ));
                }
            }
        }
    }

    /**
     * Auto-convert Word files to PDF after any save.
     */
    public function saved(Submission $submission): void
    {
        $converter = app(WordToPdfConverter::class);
        if (!$converter->isAvailable()) return;

        $wordExt = ['doc', 'docx'];
        foreach (['archivo_trabajo', 'protocolo_digital'] as $field) {
            $path = $submission->$field;
            if (!$path) continue;
            if (!in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), $wordExt)) continue;

            $pdfPath = $converter->convertStorageFile($path);
            if ($pdfPath) {
                Submission::withoutEvents(fn () => $submission->updateQuietly([$field => $pdfPath]));
            }
        }
    }
}
