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
        Schema::table('work_activity_logs', function (Blueprint $table) {
            $table->json('realization_docs_path')->after('notes')->nullable()->change();
            $table->json('control_docs_path')->after('realization_docs_path')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('work_activity_logs', function (Blueprint $table) {
            $table->string('realization_docs_path')->nullable()->change();
            $table->string('control_docs_path')->nullable()->change();
        });
    }
};
