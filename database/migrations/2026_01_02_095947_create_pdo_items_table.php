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
        Schema::create('pdo_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pdo_transaction_id')
                ->constrained('pdo_transactions')
                ->onDelete('cascade');
            $table->string('uraian');
            $table->decimal('volume', 8, 2);
            $table->string('satuan');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('jumlah', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdo_items');
    }
};
