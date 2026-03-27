<?php

namespace App\Observers;

use App\Models\Evaluation;
use App\Models\User;
use App\Notifications\SubmissionNotification;

class EvaluationObserver
{
    /**
     * Handle the Evaluation "created" event.
     */
    public function created(Evaluation $evaluation): void
    {
        $submission = $evaluation->submission;
        $committee  = $submission?->committee;

        if (!$committee) return;

        // Notify Organizers and Coordinator
        $organizers  = User::where('role', 'presidente')->get();
        $coordinator = $committee->coordinador;

        $usersToNotify = collect($organizers)->push($coordinator)->filter()->unique('id');

        foreach ($usersToNotify as $user) {
            $user->notify(new SubmissionNotification(
                title: 'Nueva Evaluación Recibida',
                body: "El miembro {$evaluation->user->name} ha evaluado el proyecto: {$submission->titulo}.",
                icon: 'heroicon-o-clipboard-document-check',
                iconColor: 'success',
                url: "/admin/submissions/{$submission->id}",
            ));
        }
    }

    /**
     * Handle the Evaluation "updated" event.
     */
    public function updated(Evaluation $evaluation): void
    {
        //
    }

    /**
     * Handle the Evaluation "deleted" event.
     */
    public function deleted(Evaluation $evaluation): void
    {
        //
    }

    /**
     * Handle the Evaluation "restored" event.
     */
    public function restored(Evaluation $evaluation): void
    {
        //
    }

    /**
     * Handle the Evaluation "force deleted" event.
     */
    public function forceDeleted(Evaluation $evaluation): void
    {
        //
    }
}

