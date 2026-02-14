<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pdo_transactions', function (Blueprint $table) {
            $table->string('status')->default('DRAFT')->after('total_jumlah');
        });
        Schema::table('pdo_items', function (Blueprint $table) {
            $table->string('status')->default('PENDING')->after('jumlah');
            $table->string('catatan_revisi')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pdo_transactions', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('pdo_items', function (Blueprint $table) {
            $table->dropColumn(['status', 'catatan_revisi']);
        });
    }
};
