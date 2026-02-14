<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterialRequisitionRequest;
use App\Http\Resources\MaterialRequisitionResource;
use App\Models\MaterialRequisition;
use App\Models\Project;
use App\Models\User;
use App\Models\Material;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewAllocationRequestNotification;
use App\Notifications\AllocationRequestStatusNotification;
use App\Services\FcmService;

class MaterialRequisitionController extends Controller
{
    use AuthorizesRequests;
    protected $fcmService;

    public function __construct(FcmService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Updated v1.1
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MaterialRequisition::with(['project', 'requester', 'items.material', 'approver']);
        $query->visibleTo($request->user());

        $query->when($request->has('project_id'), function ($q) use ($request) {
            return $q->where('project_id', $request->project_id);
        });

        $query->when($request->search, function ($q, $search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('mr_number', 'like', "%{$search}%")
                    ->orWhereHas('project', function ($projectQuery) use ($search) {
                        $projectQuery->where('job_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('requester', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        });

        $requisitions = $query->orderBy('request_date', 'desc')->paginate();
        return MaterialRequisitionResource::collection($requisitions);
    }

    // public function index()
    // {
    //     $requisitions = MaterialRequisition::with(['project', 'requester', 'items.material'])->latest()->get();
    //     return MaterialRequisitionResource::collection($requisitions);
    // }

    /**
     * Updated version v2.1.
     */
    public function indexForProject(Request $request, Project $project)
    {
        $requisitions = $project->materialRequisitions()
            ->with(['items.material', 'requester', 'approver'])
            ->visibleTo($request->user())
            ->orderBy('request_date', 'desc')
            ->paginate();

        return MaterialRequisitionResource::collection($requisitions);
    }

    // public function indexForProject(Request $request, Project $project)
    // {
    //     $requisitions = $project->materialRequisitions()
    //         ->with(['items.material', 'requester', 'approver'])
    //         ->orderBy('request_date', 'desc')
    //         ->get();

    //     return response()->json([
    //         'data' => $requisitions
    //     ]);
    // }

    /**
     * Updated v1.0
     * Display a listing of the resource.
     */
    // public function index(Project $project)
    // {
    //     $this->authorize('view', $project);
    //     $requisitions = $project->materialRequisitions()->with(['requester', 'items.material'])->latest()->get();
    //     return MaterialRequisitionResource::collection($requisitions);
    // }

    /**
     * Original.
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $requisitions = MaterialRequisition::with(['project', 'requester'])->latest()->get();
    //     return MaterialRequisitionResource::collection($requisitions);
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(StoreMaterialRequisitionRequest $request, Project $project)
    {
        $this->authorize('update', $project);
        $validatedData = $request->validated();

        try {
            $materialRequisition = DB::transaction(function () use ($validatedData, $project) {
                $prefix       = 'MR';
                $datePrefix   = Carbon::now()->format('Ym');
                $count        = MaterialRequisition::where('mr_number', 'like', "{$prefix}-{$datePrefix}-%")->count();
                $nextNumber   = $count + 1;
                $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                $mrNumber     = "{$prefix}-{$datePrefix}-{$paddedNumber}";

                $mr = $project->materialRequisitions()->create([
                    'mr_number'    => $mrNumber,
                    'request_date' => $validatedData['request_date'],
                    'notes'        => $validatedData['notes'] ?? null,
                    'status'       => 'Pending',
                    'requested_by' => auth()->id(),
                ]);

                $itemsToCreate = [];
                foreach ($validatedData['items'] as $itemData) {
                    $materialId = null;

                    if (isset($itemData['new_material_data'])) {
                        $newData = $itemData['new_material_data'];

                        $nameSlug  = Str::slug($newData['name'], '-');
                        $parts     = explode('-', $nameSlug);
                        $skuPrefix = strtoupper(substr($parts[0], 0, 3));

                        if (isset($parts[1])) {
                            $skuPrefix .= '-' . strtoupper(substr($parts[1], 0, 1));
                        }

                        $skuSuffix = mt_rand(10000, 99999);
                        $sku       = "{$skuPrefix}-{$skuSuffix}";

                        while (Material::where('sku', $sku)->exists()) {
                            $skuSuffix = mt_rand(10000, 99999);
                            $sku       = "{$skuPrefix}-{$skuSuffix}";
                        }

                        $newMaterial = Material::create([
                            'sku'  => $sku,
                            'name' => $newData['name'],
                            'unit' => $newData['unit'],
                        ]);

                        $materialId = $newMaterial->id;
                    } else if (isset($itemData['material_id'])) {
                        $materialId = $itemData['material_id'];
                    }

                    if ($materialId) {
                        $itemsToCreate[] = [
                            'material_requisition_id' => $mr->id,
                            'material_id'             => $materialId,
                            'quantity_requested'      => $itemData['quantity_requested'],
                            'created_at'              => now(),
                            'updated_at'              => now(),
                        ];
                    }
                }

                if (! empty($itemsToCreate)) {
                    $mr->items()->insert($itemsToCreate);
                }

                $mr->refresh();

                $mr->load(['project', 'items.material', 'requester']);
                $pdf      = Pdf::loadView('pdf.permintaan_material', ['data' => $mr]);
                $fileName = 'Bukti_Permintaan_Material/' . $mrNumber . '.pdf';

                Storage::disk('public')->put($fileName, $pdf->output());
                $mr->update(['pdf_path' => $fileName]);
                return $mr;
            });
            
            $recipients = User::role('Logistic')->with('fcmTokens')->get();

            if ($recipients->isNotEmpty()) {
                // Notifikasi Web
                Notification::send($recipients, new NewAllocationRequestNotification($materialRequisition, 'material'));

                // Notifikasi FCM (Push Notification)
                foreach ($recipients as $user) {
                    $tokens = $user->fcmTokens->pluck('token')->toArray();

                    if (!empty($tokens)) {
                        $notificationPayload = [
                            'title' => 'Permintaan Material Baru 📦',
                            'body' => "No: {$materialRequisition->mr_number} di Project {$project->job_name}",
                        ];

                        $dataPayload = [
                            'type' => 'material_requisition',
                            'id' => (string) $materialRequisition->id,
                            'action' => 'review'
                        ];

                        foreach ($tokens as $token) {
                            try {
                                $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                            } catch (\Exception $e) {
                                \Log::warning("FCM Fail to {$user->name}: " . $e->getMessage());
                            }
                        }
                    }
                }
            }

            // Notifikasi
            // $recipients = User::role('Logistic')->get();
            // if ($recipients->isNotEmpty()) {
            //     Notification::send($recipients, new NewAllocationRequestNotification($materialRequisition, 'material'));
            // }

            return (new MaterialRequisitionResource($materialRequisition))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create material requisition', 'message' => $e->getMessage()], 500);
        }
    }

    // public function store(StoreMaterialRequisitionRequest $request, Project $project)
    // {
    //     $this->authorize('update', $project);
    //     $validatedData = $request->validated();

    //     $materialRequisition = DB::transaction(function () use ($validatedData, $project) {
    //         $prefix = 'MR';
    //         $datePrefix = Carbon::now()->format('Ym');
    //         $count = MaterialRequisition::where('mr_number', 'like', "{$prefix}-{$datePrefix}-%")->count();
    //         $nextNumber = $count + 1;
    //         $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    //         $mrNumber = "{$prefix}-{$datePrefix}-{$paddedNumber}";

    //         $mr = $project->materialRequisitions()->create([
    //             'mr_number'    => $mrNumber,
    //             'request_date' => $validatedData['request_date'],
    //             'notes'        => $validatedData['notes'] ?? null,
    //             'status'       => 'Pending',
    //             'requested_by' => auth()->id(),
    //         ]);

    //         $itemsToCreate = [];
    //         foreach ($validatedData['items'] as $itemData) {
    //             $materialId = null;

    //             if (isset($itemData['new_material_data'])) {
    //                 $newData = $itemData['new_material_data'];

    //                 $nameSlug = Str::slug($newData['name'], '-');
    //                 $parts = explode('-', $nameSlug);
    //                 $skuPrefix = strtoupper(substr($parts[0], 0, 3));

    //                 if (isset($parts[1])) {
    //                     $skuPrefix .= '-' . strtoupper(substr($parts[1], 0, 1));
    //                 }

    //                 $skuSuffix = mt_rand(10000, 99999);
    //                 $sku = "{$skuPrefix}-{$skuSuffix}";

    //                 while (Material::where('sku', $sku)->exists()) {
    //                     $skuSuffix = mt_rand(10000, 99999);
    //                     $sku = "{$skuPrefix}-{$skuSuffix}";
    //                 }

    //                 $newMaterial = Material::create([
    //                     'sku'  => $sku,
    //                     'name' => $newData['name'],
    //                     'unit' => $newData['unit'],
    //                 ]);

    //                 $materialId = $newMaterial->id;
    //             }
    //             else if (isset($itemData['material_id'])) {
    //                 $materialId = $itemData['material_id'];
    //             }

    //             if ($materialId) {
    //                 $itemsToCreate[] = [
    //                     'material_requisition_id' => $mr->id,
    //                     'material_id'        => $materialId,
    //                     'quantity_requested' => $itemData['quantity_requested'],
    //                     'created_at'         => now(),
    //                     'updated_at'         => now(),
    //                 ];
    //             }
    //         }

    //         if (!empty($itemsToCreate)) {
    //             $mr->items()->insert($itemsToCreate);
    //         }

    //         return $mr;
    //     });

    //     return (new MaterialRequisitionResource($materialRequisition->load(['project', 'items.material', 'requester'])))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Original version.
     * Store a newly created resource in storage.
     */
    // public function store(StoreMaterialRequisitionRequest $request, Project $project)
    // {
    //     $this->authorize('update', $project);
    //     $validatedData = $request->validated();

    //     $materialRequisition = DB::transaction(function () use ($validatedData, $project) {
    //         // Nomor permintaan barang
    //         $prefix = 'MR';
    //         $datePrefix = Carbon::now()->format('Ym');
    //         $count = MaterialRequisition::where('mr_number', 'like', "{$prefix}-{$datePrefix}-%")->count();
    //         $nextNumber = $count + 1;
    //         $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    //         $mrNumber = "{$prefix}-{$datePrefix}-{$paddedNumber}";

    //         // $mr = MaterialRequisition::create([
    //         $mr = $project->materialRequisitions()->create([
    //             'mr_number' => $mrNumber,
    //             // 'project_id' => $validatedData['project_id'],
    //             'request_date' => $validatedData['request_date'],
    //             'notes' => $validatedData['notes'] ?? null,
    //             'status' => 'Pending',
    //             'requested_by' => auth()->id(),
    //         ]);

    //         $mr->items()->createMany($validatedData['items']);
    //         return $mr;
    //     });

    //     return (new MaterialRequisitionResource($materialRequisition->load(['project', 'items.material'])))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Display the specified resource.
     */
    public function show(Materialrequisition $materialRequisition)
    {
        return new MaterialRequisitionResource($materialRequisition->load(['project', 'requester', 'items.material', 'approver']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
    
    public function update(Request $request, MaterialRequisition $materialRequisition)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Approved,Rejected,Issued',
            'notes'  => 'nullable|string',
        ]);
        
        $oldStatus = $materialRequisition->status;

        DB::transaction(function () use ($validated, $materialRequisition) {
            $dataToUpdate = [
                'status' => $validated['status'],
            ];

            if ($validated['status'] === 'Issued' && is_null($materialRequisition->approved_at)) {
                $dataToUpdate['approved_by'] = auth()->id();
                $dataToUpdate['approved_at'] = now();
            }
            // Opsional: Jika status Rejected, reset approval?
            // else if ($validated['status'] === 'Rejected') {
            //     $dataToUpdate['approved_by'] = null;
            //     $dataToUpdate['approved_at'] = null;
            // }

            $materialRequisition->update($dataToUpdate);
            $this->generateAndSavePdf($materialRequisition);
        });
        
        if ($oldStatus !== $validated['status']) {
            $materialRequisition->load(['requester.fcmTokens']);
            $recipient = $materialRequisition->requester;

            if ($recipient) {
                // Notifikasi Web
                $recipient->notify(new AllocationRequestStatusNotification($materialRequisition, 'material', $validated['status']));

                // Notifikasi FCM
                $tokens = $recipient->fcmTokens->pluck('token')->toArray();

                if (!empty($tokens)) {
                    $emoji = match ($validated['status']) {
                        'Approved' => '✅',
                        'Rejected' => '❌',
                        'Issued' => '📦',
                        'Returned' => '↩️',
                        default => 'ℹ️'
                    };

                    $notificationPayload = [
                        'title' => "Permintaan Material {$validated['status']} {$emoji}",
                        'body' => "TR {$materialRequisition->mr_number} telah diperbarui menjadi {$validated['status']}.",
                    ];

                    $dataPayload = [
                        'type' => 'material_requisition',
                        'id' => (string) $materialRequisition->id,
                        'status' => $validated['status']
                    ];

                    foreach ($tokens as $token) {
                        try {
                            $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                        } catch (\Exception $e) {
                            \Log::warning("FCM Update Fail: " . $e->getMessage());
                        }
                    }
                }
            }
        }
        
        // if ($oldStatus !== $validated['status']) {
        //     $materialRequisition->load('requester');
        //     $recipient = $materialRequisition->requester;

        //     if ($recipient) {
        //         $recipient->notify(new AllocationRequestStatusNotification($materialRequisition, 'material', $validated['status']));
        //     }
        // }

        return new MaterialRequisitionResource($materialRequisition->fresh(['approver', 'project', 'items.material', 'requester']));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, MaterialRequisition $materialRequisition)
    // {
    //     // Fokus perubahan status saat 'Issued', Observer akan berjalan
    //     $validated = $request->validate([
    //         'status' => 'required|string|in:Approved,Rejected,Issued',
    //         'notes' => 'nullable|string',
    //     ]);

    //     $materialRequisition->update($validated);

    //     return new MaterialRequisitionResource($materialRequisition);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    
    public function export(Project $project, MaterialRequisition $materialRequisition)
    {
        $path       = $materialRequisition->pdf_path;
        $fileExists = $path && Storage::disk('public')->exists($path);

        if (! $path || ! $fileExists) {
            try {
                $this->generateAndSavePdf($materialRequisition);
                $materialRequisition->refresh();
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Gagal men-generate PDF secara otomatis.',
                    'error'   => $e->getMessage(),
                ], 500);
            }
        }

        // Sampai di sini, file dipastikan ADA. Lanjut download.
        $fileName = 'Permintaan_Material_' . $materialRequisition->mr_number . '.pdf';

        return Storage::disk('public')->download(
            $materialRequisition->pdf_path,
            $fileName
        );
    }
    
    // public function export(Project $project, MaterialRequisition $materialRequisition)
    // {
    //     if (! $materialRequisition->pdf_path) {
    //         return response()->json(['message' => 'PDF belum digenerate.'], 404);
    //     }

    //     if (! Storage::disk('public')->exists($materialRequisition->pdf_path)) {
    //         return response()->json(['message' => 'File PDF tidak ditemukan di server.'], 404);
    //     }

    //     $fileName = 'Permintaan_Material_' . $materialRequisition->tr_number . '.pdf';

    //     return Storage::disk('public')->download(
    //         $materialRequisition->pdf_path,
    //         $fileName
    //     );
    // }
    
    private function generateAndSavePdf(MaterialRequisition $mr)
    {
        $mr->loadMissing(['project', 'items.material', 'requester', 'approver']);
        $pdf      = Pdf::loadView('pdf.permintaan_material', ['data' => $mr]);
        $fileName = 'Bukti_Permintaan_Material/' . $mr->mr_number . '.pdf';

        Storage::disk('public')->put($fileName, $pdf->output());
        if ($mr->pdf_path !== $fileName) {
            $mr->update(['pdf_path' => $fileName]);
        }

        return $fileName;
    }
}
