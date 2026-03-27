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
            $table->index('user_id');
            $table->index('committee_id');
            $table->index('current_status_id');
            $table->index('submitted_at');
            $table->index('titulo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['committee_id']);
            $table->dropIndex(['current_status_id']);
            $table->dropIndex(['submitted_at']);
            $table->dropIndex(['titulo']);
        });
    }
};
