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
            $table->string('dictamen_pdf_path')->nullable()->after('dictamen_issued_at');
            $table->boolean('dictamen_is_signed')->default(false)->after('dictamen_pdf_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['dictamen_pdf_path', 'dictamen_is_signed']);
        });
    }
};
