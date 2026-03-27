<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['organizadora', 'investigador', 'miembro_comite'])->default('investigador');
            $table->string('documento_identidad')->nullable();
            $table->string('especialidad')->nullable();
            $table->string('institucion')->nullable();
            $table->string('curriculo_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'documento_identidad', 'especialidad', 'institucion', 'curriculo_url']);
        });
    }
};
