<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\WorkTemplate;
use App\Models\Material;
use App\Models\LaborType;

class WorkTemplateSeeder extends Seeder
{
    private $materialCache = [];
    private $laborCache = [];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Memulai seeding Work Templates...');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        WorkTemplate::truncate();
        DB::table('work_template_materials')->truncate();
        DB::table('work_template_labors')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('Caching materials and labor types...');
        $this->materialCache = Material::pluck('id', 'name')->toArray();
        $this->laborCache = LaborType::pluck('id', 'name')->toArray();

        $templates = require __DIR__ . '/data/mvp_work_templates.php';

        $this->command->info('Memproses data tree...');
        DB::transaction(function () use ($templates) {
            foreach ($templates as $level1Name => $level1Details) {
                $this->createTemplate($level1Name, $level1Details, null);
            }
        });

        $this->command->info('Seeding Work Templates selesai!');
    }


    /**
     * 22/10/2025
     * Template rekursif.
     */
    private function createTemplate(string $name, array $details, ?int $parentId): void
    {
        $template = WorkTemplate::create([
            'name' => $name,
            'parent_id' => $parentId
        ]);

        if (!empty($details['materials'])) {
            $materialsToCreate = [];
            foreach ($details['materials'] as $materialName => $quantity) {
                if ($quantity > 0 && isset($this->materialCache[$materialName])) {
                    $materialsToCreate[] = [
                        'material_id' => $this->materialCache[$materialName],
                        'quantity' => $quantity
                    ];
                } else if ($quantity > 0) {
                    $this->command->warn("Material tidak ditemukan: $materialName");
                }
            }

            if (!empty($materialsToCreate)) {
                $template->materials()->createMany($materialsToCreate);
            }
        }

        if (!empty($details['labors'])) {
            $aggregatedLabors = [];
            foreach ($details['labors'] as $laborEntry) {
                if ($laborEntry['quantity'] > 0) {
                    $laborName = $laborEntry['name'];
                    $quantity = $laborEntry['quantity'];

                    if (!isset($aggregatedLabors[$laborName])) {
                        $aggregatedLabors[$laborName] = 0;
                    }
                    $aggregatedLabors[$laborName] += $quantity;
                }
            }

            $laborsToCreate = [];
            foreach ($aggregatedLabors as $laborName => $totalQuantity) {
                if (isset($this->laborCache[$laborName])) {
                    $laborsToCreate[] = [
                        'labor_type_id' => $this->laborCache[$laborName],
                        'quantity' => $totalQuantity
                    ];
                } else {
                    $this->command->warn("Labor Type tidak ditemukan: $laborName");
                }
            }

            if (!empty($laborsToCreate)) {
                $template->labors()->createMany($laborsToCreate);
            }
        }

        if (!empty($details['children'])) {
            foreach ($details['children'] as $childName => $childDetails) {
                $this->createTemplate($childName, $childDetails, $template->id);
            }
        }
    }
}
