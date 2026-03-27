<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('committee_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('current_status_id')->nullable()->constrained('submission_statuses');
            
            // Información básica
            $table->string('titulo');
            $table->string('titulo_publico')->nullable();
            $table->string('acronimo')->nullable();
            
            // Campos Plataforma Brasil
            $table->string('area_estudio')->nullable();
            $table->string('financiamiento')->nullable();
            $table->text('resumen')->nullable();
            $table->text('introduccion')->nullable();
            $table->text('hipotesis')->nullable();
            $table->text('objetivos')->nullable();
            $table->text('metodologia')->nullable();
            $table->text('criterios_inclusion')->nullable();
            $table->text('criterios_exclusion')->nullable();
            $table->text('riesgos')->nullable();
            $table->text('beneficios')->nullable();
            $table->text('analisis_datos')->nullable();
            $table->integer('tamanio_muestra')->nullable();
            $table->json('cronograma')->nullable();
            $table->json('presupuesto')->nullable();
            $table->text('bibliografia')->nullable();
            
            // Archivos (rutas en storage)
            $table->string('archivo_trabajo')->nullable();
            $table->string('archivo_cv')->nullable();
            $table->string('formulario_cei')->nullable();
            $table->string('fotocopia_dni')->nullable();
            $table->string('constancia_alumno')->nullable();
            $table->string('protocolo_digital')->nullable();
            $table->string('declaracion_conflictos')->nullable();
            $table->json('otros_archivos')->nullable();
            
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
