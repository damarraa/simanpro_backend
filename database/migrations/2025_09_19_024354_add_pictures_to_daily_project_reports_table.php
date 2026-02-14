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
        Schema::table('daily_project_reports', function (Blueprint $table) {
            $table->json('pictures')->nullable()->after('notes');
            $table->json('attachments')->nullable()->after('pictures');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_project_reports', function (Blueprint $table) {
            $table->dropColumn('pictures');
            $table->dropColumn('attachments');
        });
    }
};
