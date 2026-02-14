<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectWorkItemRequest;
use App\Http\Requests\UpdateProjectWorkItemRequest;
use App\Http\Resources\ProjectWorkItemResource;
use App\Models\Project;
use App\Models\ProjectWorkItem;
use App\Models\SubWork;
use App\Models\Material;
use App\Models\LaborType;
use App\Models\WorkItemLabors;
use App\Models\WorkItemMaterials;
use App\Models\WorkTemplate;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectWorkItemController extends Controller
{
    use AuthorizesRequests;

    /**
     * Refactor self-referencing
     * Display a listing of the resource.
     */
    public function index(Project $project)
    {
        $workItems = $project->workItems()->with([
            'template.parent.parent'
        ])->get();

        return ProjectWorkItemResource::collection($workItems);
    }

    /**
     * Original version.
     * Display a listing of the resource.
     */
    // public function index(Project $project)
    // {
    //     return ProjectWorkItemResource::collection($project->workItems);
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Optimized version - v2 18/09/25
     * Store a newly created resource in storage.
     */
    // public function store(StoreProjectWorkItemRequest $request, Project $project)
    // {
    //     $workItem = $project->workItems()->create($request->validated());

    //     if ($workItem->sub_work_id) {
    //         $masterSubWork = SubWork::with(['masterMaterials', 'masterLabors'])->find($workItem->sub_work_id);

    //         dd($masterSubWork->toArray()); 

    //         $materialIds = $masterSubWork->masterMaterials->pluck('material_id');
    //         $laborTypeIds = $masterSubWork->masterLabors->pluck('labor_type_id');

    //         $materialsMap = Material::whereIn('id', $materialIds)->get()->keyBy('id');
    //         $laborTypesMap = LaborType::whereIn('id', $laborTypeIds)->get()->keyBy('id');

    //         $totalMaterialCost = 0;
    //         $totalLaborCost = 0;

    //         foreach ($masterSubWork->masterMaterials as $templateMaterial) {
    //             $masterMaterial = $materialsMap->get($templateMaterial->material_id);
    //             if ($masterMaterial) {
    //                 $workItem->workItemMaterials()->create([
    //                     'material_id' => $masterMaterial->id,
    //                     'quantity'    => $templateMaterial->quantity,
    //                     'unit_price'  => $masterMaterial->price ?? 0,
    //                     'unit'        => $masterMaterial->unit,
    //                 ]);
    //                 $totalMaterialCost += $templateMaterial->quantity * ($masterMaterial->price ?? 0);
    //             }
    //         }

    //         foreach ($masterSubWork->masterLabors as $templateLabor) {
    //             $masterLaborType = $laborTypesMap->get($templateLabor->labor_type_id);
    //             if ($masterLaborType) {
    //                 $workItem->workItemLabors()->create([
    //                     'labor_type_id' => $masterLaborType->id,
    //                     'quantity' => $templateLabor->quantity,
    //                     'rate' => $masterLaborType->rate ?? 0,
    //                 ]);
    //                 $totalLaborCost += $templateLabor->quantity * ($masterLaborType->rate ?? 0);
    //             }
    //         }

    //         $workItem->unit_price = $totalMaterialCost + $totalLaborCost;
    //         $workItem->total_planned_amount = $workItem->unit_price * $workItem->volume;
    //         $workItem->save();
    //     }

    //     // $workItem->load(['work', 'subWork', 'workItemMaterials.material', 'workItemLabors.laborType']);
    //     $workItem->load(['work', 'subWork', 'workItemMaterials', 'workItemLabors']);
    //     return new ProjectWorkItemResource($workItem);
    // }

    /**
     * Optimized version - v1 18/09/25
     * Store a newly created resource in storage.
     */
    // public function store(StoreProjectWorkItemRequest $request, Project $project)
    // {
    //     // Menggunakan relasi untuk membuat record baru, project_id terisi otomatis
    //     $workItem = $project->workItems()->create($request->validated());
    //     // Added 15/09/2025
    //     if ($workItem->sub_work_id) {
    //         $masterSubWork = SubWork::with(['masterMaterials', 'masterLabors'])->find($workItem->sub_work_id);

    //         $materialIds = $masterSubWork->masterMaterials->pluck('material_id');
    //         $laborTypeIds = $masterSubWork->masterLabors->pluck('labor_type_id');

    //         $materialsMap = Material::whereIn('id', $materialIds)->get()->keyBy('id');
    //         $laborTypesMap = LaborType::whereIn('id', $laborTypeIds)->get()->keyBy('id');

    //         $totalMaterialCost = 0;
    //         $totalLaborCost = 0;

    //         // Salin material dari template ke WorkItemMaterials
    //         foreach ($masterSubWork->masterMaterials as $templateMaterial) {
    //             $masterMaterial = $materialsMap->get($templateMaterial->material_id);

    //             if ($masterMaterial) {
    //                 $workItem->workItemMaterials()->create([
    //                     'material_id' => $masterMaterial->id,
    //                     'quantity' => $templateMaterial->quantity,
    //                     'unit_price' => $masterMaterial->price,
    //                     'unit' => $masterMaterial->unit,
    //                 ]);
    //                 $totalMaterialCost += $templateMaterial->quantity * $masterMaterial->price;
    //             }
    //         }

    //         // Salin labor dari template ke WorkItemLabors
    //         foreach ($masterSubWork->masterLabors as $templateLabor) {
    //             $masterLaborType = $laborTypesMap->get($templateLabor->labor_type_id);

    //             if ($masterLaborType) {
    //                 $workItem->workItemLabors()->create([
    //                     'labor_type_id' => $masterLaborType->id,
    //                     'quantity' => $templateLabor->quantity,
    //                     'rate' => $masterLaborType->rate,
    //                 ]);
    //                 $totalLaborCost += $templateLabor->quantity * $masterLaborType->rate;
    //             }
    //         }

    //         $workItem->unit_price = $totalMaterialCost + $totalLaborCost;
    //         $workItem->total_planned_amount = $workItem->unit_price * $workItem->volume;
    //         $workItem->save();
    //     }

    //     $workItem->load(['work', 'subWork', 'workItemMaterials', 'workItemLabors']);
    //     return new ProjectWorkItemResource($workItem);
    // }

    /**
     * Latest version (Work dan SubWork). 23/10/25
     */
    // public function store(StoreProjectWorkItemRequest $request, Project $project)
    // {
    //     // Menggunakan relasi untuk membuat record baru, project_id terisi otomatis
    //     $workItem = $project->workItems()->create($request->validated());
    //     // Added 15/09/2025
    //     if ($workItem->sub_work_id) {
    //         $masterSubWork = SubWork::with(['masterMaterials', 'masterLabors'])->find($workItem->sub_work_id);

    //         $totalMaterialCost = 0;
    //         $totalLaborCost = 0;

    //         // Salin material dari template ke WorkItemMaterials
    //         foreach ($masterSubWork->masterMaterials as $templateMaterial) {
    //             $masterMaterial = Material::find($templateMaterial->material_id);

    //             if ($masterMaterial) {
    //                 $workItem->workItemMaterials()->create([
    //                     'material_id' => $masterMaterial->id,
    //                     'quantity'    => $templateMaterial->quantity,
    //                     'unit_price'  => $masterMaterial->price ?? 0,
    //                     'unit'        => $masterMaterial->unit,
    //                 ]);
    //                 $totalMaterialCost += $templateMaterial->quantity * ($masterMaterial->price ?? 0);
    //             }
    //         }

    //         // Salin labor dari template ke WorkItemLabors
    //         foreach ($masterSubWork->masterLabors as $templateLabor) {
    //             $masterLaborType = LaborType::find($templateLabor->labor_type_id);

    //             if ($masterLaborType) {
    //                 $workItem->workItemLabors()->create([
    //                     'labor_type_id' => $templateLabor->labor_type_id,
    //                     'quantity' => $templateLabor->quantity,
    //                     'rate' => $masterLaborType->rate,
    //                 ]);
    //                 $totalLaborCost += $templateLabor->quantity * $masterLaborType->rate;
    //             }
    //         }

    //         // foreach ($masterSubWork->masterLabors as $masterLabor) {
    //         //     $laborRate = LaborType::find($masterLabor->labor_type_id)->rate ?? 0;
    //         //     $workItem->workItemLabors()->create([
    //         //         'labor_type_id' => $masterLabor->labor_type_id,
    //         //         'quantity' => $masterLabor->quantity,
    //         //         'rate' => $laborRate,
    //         //     ]);
    //         //     $totalLaborCost += $masterLabor->quantity * $laborRate;
    //         // }

    //         $workItem->unit_price = $totalMaterialCost + $totalLaborCost;
    //         $workItem->total_planned_amount = $workItem->unit_price * $workItem->volume;
    //         $workItem->save();
    //     }

    //     // $workItem->load(['work', 'subWork', 'workItemMaterials', 'workItemLabors']);
    //     $workItem->load(['work', 'subWork', 'workItemMaterials.material', 'workItemLabors.laborType']);
    //     return new ProjectWorkItemResource($workItem);
    // }

    /**
     * Refactor ke Self-Referencing version - 23/10/25.
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectWorkItemRequest $request, Project $project)
    {
        $validated = $request->validated();
        $workItem = $project->workItems()->create([
            'work_template_id' => $validated['work_template_id'],
            'unit' => $validated['unit'],
            'volume' => $validated['volume'],
            'description' => $validated['description'] ?? null,
        ]);

        $masterTemplate = WorkTemplate::with(['materials.material', 'labors.laborType'])
            ->find($validated['work_template_id']);

        if ($masterTemplate) {
            $totalMaterialCost = 0;
            $totalLaborCost = 0;

            foreach ($masterTemplate->materials as $templateMaterial) {
                $masterMaterial = $templateMaterial->material;

                if ($masterMaterial) {
                    $workItem->workItemMaterials()->create([
                        'material_id' => $masterMaterial->id,
                        'quantity'    => $templateMaterial->quantity,
                        'unit_price'  => $masterMaterial->price ?? 0,
                        'unit'        => $masterMaterial->unit,
                    ]);
                    $totalMaterialCost += $templateMaterial->quantity * ($masterMaterial->price ?? 0);
                }
            }

            foreach ($masterTemplate->labors as $templateLabor) {
                $masterLaborType = $templateLabor->laborType;

                if ($masterLaborType) {
                    $workItem->workItemLabors()->create([
                        'labor_type_id' => $templateLabor->labor_type_id,
                        'quantity' => $templateLabor->quantity,
                        'rate' => $masterLaborType->rate,
                    ]);
                    $totalLaborCost += $templateLabor->quantity * $masterLaborType->rate;
                }
            }

            $workItem->unit_price = $totalMaterialCost + $totalLaborCost;
            $workItem->total_planned_amount = $workItem->unit_price * $workItem->volume;
            $workItem->save();
        }

        $workItem->load([
            'template.parent.parent',
            'workItemMaterials.material',
            'workItemLabors.laborType'
        ]);

        return new ProjectWorkItemResource($workItem);
    }
    
    /**
     * Akomodasi create dari laporan harian.
     * Updated untuk L2.
     */
    public function storeFromActivity(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50', // Tambahan input unit
        ]);

        $lainnyaTemplate = WorkTemplate::firstOrCreate(
            ['name' => 'Lainnya'],
            ['parent_id' => null]
        );

        $template = WorkTemplate::firstOrCreate(
            [
                'name' => $validated['name'],
                'parent_id' => $lainnyaTemplate->id,
            ]
        );

        $newWorkItem = $project->workItems()->create([
            'work_template_id' => $template->id,
            'volume' => 0,
            'unit' => $validated['unit'], // Ambil unit dari input request
            // 'unit' => 'keg',
            'volume' => 0,
            'unit_price' => 0,
            'total_planned_amount' => 0,
            'description' => 'Item pekerjaan tambahan dari laporan harian (Lainnya).',
            'created_by' => auth()->id(),
        ]);

        $newWorkItem->load(['template.parent.parent']);

        return (new ProjectWorkItemResource($newWorkItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
    
    /**
     * Akomodasi create dari laporan harian.
     * Updated untuk L2.
     */
    // public function storeFromActivity(Request $request, Project $project)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //     ]);

    //     $lainnyaTemplate = WorkTemplate::firstOrCreate(
    //         ['name' => 'Lainnya'],
    //         ['parent_id' => null]
    //     );

    //     $template = WorkTemplate::firstOrCreate(
    //         [
    //             'name' => $validated['name'],
    //             'parent_id' => $lainnyaTemplate->id,
    //         ]
    //     );

    //     // $template = WorkTemplate::firstOrCreate(
    //     //     ['name' => $validated['name']],
    //     //     ['parent_id' => null]
    //     // );

    //     $newWorkItem = $project->workItems()->create([
    //         'work_template_id' => $template->id,
    //         'volume' => 0,
    //         'unit' => 'keg',
    //         'volume' => 0,
    //         'unit_price' => 0,
    //         'total_planned_amount' => 0,
    //         'description' => 'Item pekerjaan tambahan dari laporan harian (Lainnya).',
    //         'created_by' => auth()->id(),
    //     ]);

    //     $newWorkItem->load(['template.parent.parent']);

    //     return (new ProjectWorkItemResource($newWorkItem))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Refactor ke Self-Referencing - 23/10/25.
     * Display the specified resource.
     */
    public function show(ProjectWorkItem $workItem)
    {
        return new ProjectWorkItemResource($workItem->load([
            'workItemMaterials.material',
            'workItemLabors.laborType',
            'template.parent.parent'
        ]));
    }

    /**
     * Original version.
     * Display the specified resource.
     */
    // public function show(ProjectWorkItem $workItem)
    // {
    //     // Load relasi detailnya
    //     return new ProjectWorkItemResource($workItem->load(['workItemMaterials.material', 'workItemLabors.laborType', 'work', 'subWork',]));
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update v1.0.1 - 14/10/25
     * Update the specified resource in storage.
     * Latest version (Work > Sub Work) sudah sesuai dengan Self-Referencing - 23/10/25.
     */
    public function update(UpdateProjectWorkItemRequest $request, ProjectWorkItem $workItem)
    {
        $validated = $request->validated();

        // 1. Update data utama dari work item (name, volume, dll.)
        // Kita gunakan array_filter untuk hanya mengambil data yang dikirim oleh request
        // $workItem->update(array_filter([
        //     'unit' => $validated['unit'] ?? null,
        //     'volume' => $validated['volume'] ?? null,
        //     'description' => $validated['description'] ?? null,
        //     'contract_value' => $validated['contract_value'] ?? null,
        // ]));

        $workItem->update(array_filter(
            [
                'unit' => $validated['unit'] ?? null,
                'volume' => $validated['volume'] ?? null,
                'description' => $validated['description'] ?? null,
                'contract_value' => $validated['contract_value'] ?? null,
                'realized_volume' => $validated['realized_volume'] ?? null,
            ],
            fn($value) => !is_null($value)
        ));

        // 2. Proses sinkronisasi untuk materials jika ada dalam request
        if (isset($validated['materials'])) {
            $materialIdsToKeep = [];

            foreach ($validated['materials'] as $materialData) {
                if (isset($materialData['id']) && $materialData['id']) {
                    $material = WorkItemMaterials::find($materialData['id']);
                    if ($material) {
                        $material->update([
                            'quantity' => $materialData['quantity'],
                            'unit_price' => $materialData['unit_price'],
                        ]);
                        $materialIdsToKeep[] = $material->id;
                    }
                } else {
                    $newMaterial = $workItem->workItemMaterials()->create([
                        'material_id' => $materialData['material_id'],
                        'quantity' => $materialData['quantity'],
                        'unit_price' => $materialData['unit_price'],
                        'unit' => $materialData['unit'],
                        // Pastikan model WorkItemMaterials punya 'unit' di $fillable jika diperlukan
                        // 'unit' => $materialData['material']['unit'] ?? null, 
                    ]);
                    $materialIdsToKeep[] = $newMaterial->id;
                }
            }
            // Hapus material lain yang tidak ada dalam request (yang dihapus oleh user di frontend)
            $workItem->workItemMaterials()->whereNotIn('id', $materialIdsToKeep)->delete();
        }

        // 3. Proses sinkronisasi yang sama untuk labors
        if (isset($validated['labors'])) {
            $laborIdsToKeep = [];
            foreach ($validated['labors'] as $laborData) {
                if (isset($laborData['id']) && $laborData['id']) {
                    $labor = WorkItemLabors::find($laborData['id']);
                    if ($labor) {
                        $labor->update([
                            'quantity' => $laborData['quantity'],
                            'rate' => $laborData['rate'],
                        ]);
                        $laborIdsToKeep[] = $labor->id;
                    }
                } else {
                    $newLabor = $workItem->workItemLabors()->create([
                        'labor_type_id' => $laborData['labor_type_id'],
                        'quantity' => $laborData['quantity'],
                        'rate' => $laborData['rate'],
                    ]);
                    $laborIdsToKeep[] = $newLabor->id;
                }
            }
            $workItem->workItemLabors()->whereNotIn('id', $laborIdsToKeep)->delete();
        }

        // Kembalikan data terbaru setelah semua Observer selesai berjalan
        return new ProjectWorkItemResource($workItem->fresh()->load(['workItemMaterials.material', 'workItemLabors.laborType']));
    }

    /**
     * Orignal
     * Update the specified resource in storage.
     */
    // public function update(UpdateProjectWorkItemRequest $request, ProjectWorkItem $workItem)
    // {
    //     $validated = $request->validated();

    //     // 1. Update data utama dari work item (name, volume, dll.)
    //     // Kita gunakan array_filter untuk hanya mengambil data yang dikirim oleh request
    //     $workItem->update(array_filter([
    //         // 'name' => $validated['name'] ?? null,
    //         'unit' => $validated['unit'] ?? null,
    //         'volume' => $validated['volume'] ?? null,
    //         'description' => $validated['description'] ?? null,
    //     ]));

    //     // 2. Proses sinkronisasi untuk materials jika ada dalam request
    //     if (isset($validated['materials'])) {
    //         $materialIdsToKeep = [];

    //         foreach ($validated['materials'] as $materialData) {
    //             // Jika ada ID, update. Jika tidak ada, buat baru.
    //             $material = $workItem->workItemMaterials()->updateOrCreate(
    //                 ['id' => $materialData['id'] ?? null],
    //                 $materialData
    //             );
    //             $materialIdsToKeep[] = $material->id;
    //         }
    //         // Hapus material lain yang tidak ada dalam request (yang dihapus oleh user di frontend)
    //         $workItem->workItemMaterials()->whereNotIn('id', $materialIdsToKeep)->delete();
    //     }

    //     // 3. Proses sinkronisasi yang sama untuk labors
    //     if (isset($validated['labors'])) {
    //         $laborIdsToKeep = [];
    //         foreach ($validated['labors'] as $laborData) {
    //             $labor = $workItem->workItemLabors()->updateOrCreate(
    //                 ['id' => $laborData['id'] ?? null],
    //                 $laborData
    //             );
    //             $laborIdsToKeep[] = $labor->id;
    //         }
    //         $workItem->workItemLabors()->whereNotIn('id', $laborIdsToKeep)->delete();
    //     }

    //     // Kembalikan data terbaru setelah semua Observer selesai berjalan
    //     return new ProjectWorkItemResource($workItem->fresh()->load(['workItemMaterials', 'workItemLabors']));
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProjectWorkItem $workItem)
    {
        // Jalankan otorisasi dari policy
        $this->authorize('delete', $workItem);

        $workItem->delete();

        // Kembalikan response kosong yang menandakan sukses
        return response()->noContent();
    }
}
