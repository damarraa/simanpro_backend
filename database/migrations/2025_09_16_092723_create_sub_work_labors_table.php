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
        Schema::create('sub_work_labors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_work_id')->constrained('sub_works')->cascadeOnDelete();
            $table->foreignId('labor_type_id')->constrained('labor_types')->cascadeOnDelete();
            $table->decimal('quantity', 10, 4);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_work_labors');
    }
};
