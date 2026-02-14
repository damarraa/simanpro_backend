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
            $table->string('supervisor_name')->nullable()->after('notes');
            $table->string('supervisor_position')->nullable()->after('supervisor_name');
            $table->text('supervisor_signature')->nullable()->after('supervisor_position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_project_reports', function (Blueprint $table) {
            $table->dropColumn('supervisor_name');
            $table->dropColumn('supervisor_position');
            $table->dropColumn('supervisor_signature');
        });
    }
};
