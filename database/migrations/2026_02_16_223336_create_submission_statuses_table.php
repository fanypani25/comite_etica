<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('color', 7)->default('#9ca3af'); // hex color
            $table->integer('orden')->default(0);
            $table->boolean('es_final')->default(false);
            $table->timestamps();
        });
        
        // Insertar estados predeterminados
        DB::table('submission_statuses')->insert([
            ['nombre' => 'Pendiente', 'color' => '#fbbf24', 'orden' => 1, 'es_final' => false],
            ['nombre' => 'En Revisión', 'color' => '#3b82f6', 'orden' => 2, 'es_final' => false],
            ['nombre' => 'Aprobado', 'color' => '#10b981', 'orden' => 3, 'es_final' => true],
            ['nombre' => 'Aprobado con Modificaciones', 'color' => '#8b5cf6', 'orden' => 4, 'es_final' => true],
            ['nombre' => 'Rechazado', 'color' => '#ef4444', 'orden' => 5, 'es_final' => true],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_statuses');
    }
};
