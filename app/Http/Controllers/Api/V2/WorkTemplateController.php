<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\WorkTemplate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WorkTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $templates = WorkTemplate::whereNull('parent_id')
                ->with('recursiveChildren')
                ->get();

            return response()->json($templates);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data template pekerjaan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:work_templates,id',
            'materials' => 'nullable|array',
            'materials.*.material_id' => 'required|exists:materials,id',
            'materials.*.quantity' => 'required|numeric|min:0.001',
            'labors' => 'nullable|array',
            'labors.*.labor_type_id' => 'required|exists:labor_types,id',
            'labors.*.quantity' => 'required|numeric|min:0.001',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $template = DB::transaction(function () use ($request) {
                $template = WorkTemplate::create([
                    'name' => $request->name,
                    'parent_id' => $request->parent_id,
                ]);

                if ($request->has('materials')) {
                    foreach ($request->materials as $material) {
                        $template->materials()->create([
                            'material_id' => $material['material_id'],
                            'quantity' => $material['quantity'],
                        ]);
                    }
                }

                if ($request->has('labors')) {
                    foreach ($request->labors as $labor) {
                        $template->labors()->create([
                            'labor_type_id' => $labor['labor_type_id'],
                            'quantity' => $labor['quantity'],
                        ]);
                    }
                }

                return $template;
            });

            return response()->json($template->load('materials', 'labors'), 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menyimpan template pekerjaan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkTemplate $workTemplate): JsonResponse
    {
        return response()->json($workTemplate->load('children', 'materials', 'labors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WorkTemplate $workTemplate): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:work_templates,id',
            'materials' => 'nullable|array',
            'materials.*.material_id' => 'required|exists:materials,id',
            'materials.*.quantity' => 'required|numeric|min:0.0001',
            'labors' => 'nullable|array',
            'labors.*.labor_type_id' => 'required|exists:labor_types,id',
            'labors.*.quantity' => 'required|numeric|min:0.0001',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $updatedTemplate = DB::transaction(function () use ($request, $workTemplate) {
                $workTemplate->update([
                    'name' => $request->name,
                    'parent_id' => $request->parent_id,
                ]);

                $workTemplate->materials()->delete();
                $workTemplate->labors()->delete();

                if ($request->has('materials')) {
                    foreach ($request->materials as $material) {
                        $workTemplate->materials()->create([
                            'material_id' => $material['material_id'],
                            'quantity' => $material['quantity'],
                        ]);
                    }
                }

                if ($request->has('labors')) {
                    foreach ($request->labors as $labor) {
                        $workTemplate->labors()->create([
                            'labor_type_id' => $labor['labor_type_id'],
                            'quantity' => $labor['quantity'],
                        ]);
                    }
                }

                return $workTemplate;
            });

            return response()->json($updatedTemplate->load('materials', 'labors'));
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui template pekerjaan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkTemplate $workTemplate): JsonResponse
    {
        try {
            $workTemplate->delete();
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus template pekerjaan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
