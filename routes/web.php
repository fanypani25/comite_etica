<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirección para cuando el middleware 'auth' no encuentra la ruta 'login'
Route::get('/login', function () {
    return redirect()->route('filament.admin.auth.login');
})->name('login');

Route::get('/protocolos-aprobados', function () {
    $approvedSubmissions = \App\Models\Submission::where('current_status_id', 3)
        ->with('user')
        ->orderBy('updated_at', 'desc')
        ->get();
        
    return view('protocolos-aprobados', compact('approvedSubmissions'));
});

// Pública: descarga de protocolo con conversión Word→PDF si LibreOffice está disponible
Route::get('/protocolos/{submission}/descargar', [App\Http\Controllers\ProtocolDownloadController::class, 'download'])->name('protocolo.descargar');

// Dictamen dinámico — solo accesible con autenticación
Route::middleware(['web', 'auth'])->get('/dictamen/{submission}/preview', function (\App\Models\Submission $submission) {
    $verdictMap = [
        3 => ['label' => 'APROBADO', 'sentence' => 'cumple con los criterios éticos para la temática de la investigación y ha sido APROBADO', 'color' => '#16a34a'],
        4 => ['label' => 'APROBACIÓN CONDICIONADA', 'sentence' => 'requiere correcciones señaladas por el CEI-R para obtener la aprobación final', 'color' => '#d97706'],
        5 => ['label' => 'NO APROBADO', 'sentence' => 'no cumple con los aspectos éticos requeridos por el CEI-R', 'color' => '#dc2626'],
    ];

    $statusId = $submission->current_status_id;
    $verdict = $verdictMap[$statusId] ?? ['label' => $submission->currentStatus?->nombre ?? 'EN REVISIÓN', 'sentence' => 'ha sido evaluado por el CEI-R', 'color' => '#555'];

    return view('dictamen', [
        'submission'      => $submission->load(['user', 'committee']),
        'verdictLabel'    => $verdict['label'],
        'verdictSentence' => $verdict['sentence'],
        'verdictColor'    => $verdict['color'],
    ]);
})->name('dictamen.preview');

Route::middleware(['web', 'auth'])->get('/admin/reportes/chart-data', [App\Http\Controllers\ReportExportController::class, 'chartData'])->name('admin.reportes.chartData');
Route::middleware(['web', 'auth'])->get('/admin/reportes/export', [App\Http\Controllers\ReportExportController::class, 'export'])->name('admin.reportes.export');

use App\Http\Controllers\Auth\GoogleController;


Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

