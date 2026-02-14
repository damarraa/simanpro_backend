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
        Schema::table('tool_requisitions', function (Blueprint $table) {
            $table->foreignId('origin_warehouse_id')->nullable()->after('project_id')->constrained('warehouses');
            $table->timestamp('returned_at')->nullable()->after('approved_at');
            $table->foreignId('received_by')->nullable()->after('returned_at')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tool_requisitions', function (Blueprint $table) {
            //
        });
    }
};
