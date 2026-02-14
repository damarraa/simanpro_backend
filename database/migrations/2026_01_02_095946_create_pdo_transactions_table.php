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
        Schema::create('pdo_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('no_pdo')->unique();
            $table->date('tgl_pdo');

            $table->foreignId('project_id')
                ->constrained('projects')
                ->onDelete('cascade');
            $table->foreignId('pemohon_id')
                ->constrained('users')
                ->onDelete('restrict');
            $table->foreignId('pemeriksa_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');
            $table->foreignId('direktur_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');
                
            $table->string('eviden_bon_path')->nullable();
            $table->string('pdf_url')->nullable();
            $table->decimal('total_jumlah', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdo_transactions');
    }
};
