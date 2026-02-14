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
        Schema::table('project_work_items', function (Blueprint $table) {
            $table->foreignId('work_template_id')->nullable()->after('project_id')->constrained('work_templates');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_work_items', function (Blueprint $table) {
            $table->dropForeign(['work_template_id']);
            $table->dropColumn('work_template_id');
        });
    }
};
