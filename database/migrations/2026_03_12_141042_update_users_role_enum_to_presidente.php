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
        // We use raw SQL because changing ENUM values is easier this way in MySQL
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('presidente', 'investigador', 'miembro_comite') DEFAULT 'investigador'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presidente', function (Blueprint $table) {
            //
        });
    }
};
