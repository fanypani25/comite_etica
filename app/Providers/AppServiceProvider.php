<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register observers
        \App\Models\Submission::observe(\App\Observers\SubmissionObserver::class);
        \App\Models\Evaluation::observe(\App\Observers\EvaluationObserver::class);

        // Register policies
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Submission::class, \App\Policies\SubmissionPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Committee::class, \App\Policies\CommitteePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\User::class, \App\Policies\UserPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Evaluation::class, \App\Policies\EvaluationPolicy::class);
    }
}
