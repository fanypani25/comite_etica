<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Plazos
            $table->timestamp('deadline_committee_at')->nullable();
            $table->timestamp('deadline_student_at')->nullable();
            $table->timestamp('deadline_president_at')->nullable();
            
            // Dictamen final
            $table->string('dictamen_number')->nullable();
            $table->string('dictamen_year')->nullable();
            $table->text('dictamen_verdict')->nullable();
            $table->timestamp('dictamen_issued_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn([
                'deadline_committee_at',
                'deadline_student_at',
                'deadline_president_at',
                'dictamen_number',
                'dictamen_year',
                'dictamen_verdict',
                'dictamen_issued_at',
            ]);
        });
    }
};
