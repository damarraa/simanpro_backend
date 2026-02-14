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
            $table->dropColumn('name');

            $table->foreignId('work_id')->after('project_id')->nullable()->constrained('works')->cascadeOnDelete();
            $table->foreignId('sub_work_id')->after('work_id')->nullable()->constrained('sub_works')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_work_items', function (Blueprint $table) {
            $table->dropForeign(['work_id']);
            $table->dropForeign(['sub_work_id']);
            $table->dropColumn(['work_id', 'sub_work_id']);

            $table->string('name')->after('id');
        });
    }
};
