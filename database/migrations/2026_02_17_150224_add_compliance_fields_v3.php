<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->string('tutor')->nullable()->after('user_id');
            $table->string('dependencia')->nullable()->after('tutor');
            $table->string('linea_investigacion')->nullable()->after('dependencia');
            $table->integer('nro_paginas_protocolo')->nullable()->after('linea_investigacion');
            $table->string('telefono_investigador')->nullable()->after('nro_paginas_protocolo');
            $table->string('email_investigador')->nullable()->after('telefono_investigador');
            $table->string('archivo_cv_tutor')->nullable()->after('email_investigador');
        });

        Schema::table('evaluations', function (Blueprint $table) {
            $table->string('nro_dictamen')->nullable()->after('recomendacion');
            $table->integer('anio_dictamen')->nullable()->after('nro_dictamen');
        });

        Schema::table('committee_user', function (Blueprint $table) {
            $table->string('rol')->nullable()->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn([
                'tutor', 'dependencia', 'linea_investigacion', 
                'nro_paginas_protocolo', 'telefono_investigador', 
                'email_investigador', 'archivo_cv_tutor'
            ]);
        });

        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropColumn(['nro_dictamen', 'anio_dictamen']);
        });

        Schema::table('committee_user', function (Blueprint $table) {
            $table->dropColumn('rol');
        });
    }
};
