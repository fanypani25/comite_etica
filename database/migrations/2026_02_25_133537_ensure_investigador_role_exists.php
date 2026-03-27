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
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'investigador', 'guard_name' => 'web']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Generalmente no eliminamos roles en el down si pueden haber usuarios asociados,
        // pero podemos hacerlo si es estrictamente necesario.
        // \Spatie\Permission\Models\Role::where('name', 'investigador')->delete();
    }
};
