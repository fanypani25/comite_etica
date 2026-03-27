<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Submission;

$submissions = Submission::where('current_status_id', 3)->get();
echo "Approved Submissions: " . $submissions->count() . "\n";
foreach ($submissions as $s) {
    echo "ID: {$s->id} | Dictamen: '{$s->dictamen_pdf_path}' | Protocolo: '{$s->protocolo_digital}' | Trabajo: '{$s->archivo_trabajo}'\n";
}
