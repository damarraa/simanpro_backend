<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            UserSeeder::class,
            AdditionalUserSeeder::class,
            ClientSeeder::class,
            JobSeeder::class,
            SupplierSeeder::class,

            // Master Data yang bergantung pada Fondasi
            WarehouseSeeder::class,
            MaterialSeeder::class,
            ToolSeeder::class,

            // Data Utama yang bergantung pada Master Data
            ProjectSeeder::class,
            DailyProjectReportSeeder::class,
            InventoryStockSeeder::class,
            VehicleSeeder::class,

            // WorkListSeeder::class,
            // SubWorkSeeder::class,
            // SubWorkTemplateSeeder::class,

            LaborTypeSeeder::class,
            
            // Batch Material dari RAB
            MasterMaterialPartOneSeeder::class,
            MasterMaterialPartTwoSeeder::class,
            MasterMaterialPartThreeSeeder::class,
            MasterMaterialPartFourSeeder::class,
            MasterMaterialPartFiveSeeder::class,

            // Set awal tanpa Permission sebelum ada RBAC
            GiveAllPermissionSeeder::class,

            // Batch SubWorkTemplate dari RAB
            // SubWorkTemplatePartOneSeeder::class,

            // Self-referencing (tree)
            WorkTemplateSeeder::class,
        ]);
    }
}
