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
        Schema::table('clients', function (Blueprint $table) {
            $table->text('address')->nullable()->after('client_phone');
            $table->string('email')->nullable()->after('address');
            $table->string('website_link')->nullable()->after('email');
            $table->enum('client_type', ['Individu', 'Perusahaan', 'Distributor', 'Mitra'])
                ->default('perusahaan')
                ->after('website_link');
            $table->string('industry')->nullable()->after('client_type');
            $table->string('logo_path')->nullable()->after('industry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'email',
                'website_link',
                'client_type',
                'industry',
                'logo_path'
            ]);
        });
    }
};
