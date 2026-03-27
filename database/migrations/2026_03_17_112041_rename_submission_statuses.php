<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('submission_statuses')->where('id', 3)->update(['nombre' => 'Dictamen de Aprobación']);
        DB::table('submission_statuses')->where('id', 4)->update(['nombre' => 'Aprobación Condicionada']);
        DB::table('submission_statuses')->where('id', 5)->update(['nombre' => 'No Aprobación']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('submission_statuses')->where('id', 3)->update(['nombre' => 'Aprobado']);
        DB::table('submission_statuses')->where('id', 4)->update(['nombre' => 'Aprobado con Modificaciones']);
        DB::table('submission_statuses')->where('id', 5)->update(['nombre' => 'Rechazado']);
    }
};
