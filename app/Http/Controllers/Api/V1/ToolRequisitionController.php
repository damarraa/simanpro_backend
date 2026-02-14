<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreToolRequisitionRequest;
use App\Http\Resources\ToolRequisitionResource;
use App\Models\AssetAssignment;
use App\Models\AssetLocation;
use App\Models\Project;
use App\Models\Tool;
use App\Models\ToolRequisition;
use App\Models\User;
use App\Services\FcmService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewAllocationRequestNotification;
use App\Notifications\AllocationRequestStatusNotification;

class ToolRequisitionController extends Controller
{
    protected $fcmService;

    public function __construct(FcmService $fcmService)
    {
        $this->fcmService = $fcmService;
    }
    
    /**
     * Updated version.
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ToolRequisition::with(['project', 'requester', 'items.tool', 'approver']);
        $query->visibleTo($request->user());

        $query->when($request->has('project_id'), function ($q) use ($request) {
            return $q->where('project_id', $request->project_id);
        });
        
        $query->when($request->search, function ($q, $search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('tr_number', 'like', "%{$search}%")
                    ->orWhereHas('project', function ($projectQuery) use ($search) {
                        $projectQuery->where('job_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('requester', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        });

        $requisitions = $query->orderBy('request_date', 'desc')->paginate();
        return ToolRequisitionResource::collection($requisitions);
    }

    /**
     * Updated version.
     */
    public function indexForProject(Request $request, Project $project)
    {
        $requisitions = $project->toolRequisitions()
            ->with(['items.tool', 'requester', 'approver'])
            ->visibleTo($request->user())
            ->orderBy('request_date', 'desc')
            ->paginate();

        return ToolRequisitionResource::collection($requisitions);
    }
    
    /**
     * Original version.
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $requisitions = ToolRequisition::with(['project', 'requester', 'items.tool'])->latest()->get();
    //     return ToolRequisitionResource::collection($requisitions);
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    
    public function store(StoreToolRequisitionRequest $request, Project $project)
    {
        $validatedData = $request->validated();

        try {
            $toolRequisition = DB::transaction(function () use ($validatedData, $project) {
                $prefix = 'TR';
                $datePrefix = Carbon::now()->format('Ym');
                $count = ToolRequisition::where('tr_number', 'like', "{$prefix}-{$datePrefix}-%")->count();
                $nextNumber = $count + 1;
                $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                $trNumber = "{$prefix}-{$datePrefix}-{$paddedNumber}";

                $tr = $project->ToolRequisitions()->create([
                    'tr_number' => $trNumber,
                    'request_date' => $validatedData['request_date'] ?? now(),
                    'notes' => $validatedData['notes'] ?? null,
                    'status' => 'Pending',
                    'requested_by' => auth()->id(),
                ]);

                $itemsToCreate = [];
                foreach ($validatedData['items'] as $itemData) {
                    $toolId = null;
                    if (isset($itemData['new_tool_data'])) {
                        $newData = $itemData['new_tool_data'];
                        $nameSlug = Str::slug($newData['name'], '-');
                        $parts = explode('-', $nameSlug);
                        $codePrefix = strtoupper(substr($parts[0], 0, 3));

                        if (isset($parts[1])) {
                            $codePrefix .= '-' . strtoupper(substr($parts[1], 0, 1));
                        }
                        $codeSuffix = mt_rand(1000, 9999);
                        $toolCode = "{$codePrefix}-{$codeSuffix}";

                        while (Tool::where('tool_code', $toolCode)->exists()) {
                            $codeSuffix = mt_rand(1000, 9999);
                            $toolCode = "{$codePrefix}-{$codeSuffix}";
                        }

                        $newTool = Tool::create([
                            'tool_code' => $toolCode,
                            'name' => $newData['name'],
                        ]);

                        $toolId = $newTool->id;
                    } else if (isset($itemData['tool_id'])) {
                        $toolId = $itemData['tool_id'];
                    }

                    if ($toolId) {
                        $itemsToCreate[] = [
                            'tool_requisition_id' => $tr->id,
                            'tool_id' => $toolId,
                            'quantity_requested' => $itemData['quantity_requested'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                if (!empty($itemsToCreate)) {
                    DB::table('tool_requisition_items')->insert($itemsToCreate);
                }

                // $tr->load(['project', 'items.tool', 'requester']);
                // $pdf = Pdf::loadView('pdf.peminjaman_alat', ['data' => $tr]);
                // $fileName = 'Bukti_Permintaan_Alat/' . $trNumber . '.pdf';

                // Storage::disk('public')->put($fileName, $pdf->output());
                // $tr->update(['pdf_path' => $fileName]);
                
                $this->generateAndSavePdf($tr);
                return $tr;
            });

            $recipients = User::role('Logistic')->with('fcmTokens')->get();
            \Log::info("FCM Debug: Ditemukan " . $recipients->count() . " user Logistic.");

            if ($recipients->isNotEmpty()) {
                // Notifikasi Web
                Notification::send($recipients, new NewAllocationRequestNotification($toolRequisition, 'tool'));

                // Notifikasi FCM (Push Notification)
                foreach ($recipients as $user) {
                    $tokens = $user->fcmTokens->pluck('token')->toArray();

                    if (empty($tokens)) {
                        \Log::warning("FCM Debug: User {$user->name} tidak punya device token.");
                        continue;
                    }

                    \Log::info("FCM Debug: Mengirim ke User {$user->name} dengan " . count($tokens) . " token.");

                    if (!empty($tokens)) {
                        $notificationPayload = [
                            'title' => 'Permintaan Alat Baru 🛠️',
                            'body' => "No: {$toolRequisition->tr_number} di Project {$project->job_name}",
                        ];

                        $dataPayload = [
                            'type' => 'tool_requisition',
                            'id' => (string) $toolRequisition->id,
                            'action' => 'review'
                        ];

                        foreach ($tokens as $token) {
                            try {
                                $response = $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                                \Log::info("FCM Sukses kirim ke token " . substr($token, 0, 10) . "... Respon: " . json_encode($response));
                            } catch (\Exception $e) {
                                \Log::warning("FCM Fail to {$user->name}: " . $e->getMessage());
                                \Log::error("FCM GAGAL ke token " . substr($token, 0, 10) . "... Error: " . $e->getMessage());
                            }
                        }
                    }
                }
            }

            // Notifikasi
            // $recipients = User::role('Logistic')->get();
            // if ($recipients->isNotEmpty()) {
            //     Notification::send($recipients, new NewAllocationRequestNotification($toolRequisition, 'tool'));
            // }

            return (new ToolRequisitionResource($toolRequisition))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create tool requisition', 'message' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Updated v1.0.
     * Store a newly created resource in storage.
     */
    // public function store(StoreToolRequisitionRequest $request, Project $project)
    // {
    //     $validatedData = $request->validated();

    //     $toolRequisition = DB::transaction(function () use ($validatedData, $project) {
    //         $prefix = 'TR';
    //         $datePrefix = Carbon::now()->format('Ym');
    //         $count = ToolRequisition::where('tr_number', 'like', "{$prefix}-{$datePrefix}-%")->count();
    //         $nextNumber = $count + 1;
    //         $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    //         $trNumber = "{$prefix}-{$datePrefix}-{$paddedNumber}";

    //         $tr = $project->ToolRequisitions()->create([
    //             'tr_number' => $trNumber,
    //             'request_date' => $validatedData['request_date'] ?? now(),
    //             'notes' => $validatedData['notes'] ?? null,
    //             'status' => 'Pending',
    //             'requested_by' => auth()->id(),
    //         ]);

    //         $itemsToCreate = [];
    //         foreach ($validatedData['items'] as $itemData) {
    //             $toolId = null;
    //             if (isset($itemData['new_tool_data'])) {
    //                 $newData = $itemData['new_tool_data'];
    //                 $nameSlug = Str::slug($newData['name'], '-');
    //                 $parts = explode('-', $nameSlug);
    //                 $codePrefix = strtoupper(substr($parts[0], 0, 3));

    //                 if (isset($parts[1])) {
    //                     $codePrefix .= '-' . strtoupper(substr($parts[1], 0, 1));
    //                 }
    //                 $codeSuffix = mt_rand(1000, 9999);
    //                 $toolCode = "{$codePrefix}-{$codeSuffix}";

    //                 while (Tool::where('tool_code', $toolCode)->exists()) {
    //                     $codeSuffix = mt_rand(1000, 9999);
    //                     $toolCode = "{$codePrefix}-{$codeSuffix}";
    //                 }

    //                 $newTool = Tool::create([
    //                     'tool_code' => $toolCode,
    //                     'name' => $newData['name'],
    //                 ]);

    //                 $toolId = $newTool->id;
    //             } else if (isset($itemData['tool_id'])) {
    //                 $toolId = $itemData['tool_id'];
    //             }

    //             if ($toolId) {
    //                 $itemsToCreate[] = [
    //                     'tool_requisition_id' => $tr->id,
    //                     'tool_id' => $toolId,
    //                     'quantity_requested' => $itemData['quantity_requested'],
    //                     'created_at' => now(),
    //                     'updated_at' => now(),
    //                 ];
    //             }
    //         }

    //         if (!empty($itemsToCreate)) {
    //             DB::table('tool_requisition_items')->insert($itemsToCreate);
    //         }
    //         return $tr;
    //     });

    //     return (new ToolRequisitionResource($toolRequisition->load(['project', 'items.tool', 'requester'])))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Display the specified resource.
     */
    public function show(ToolRequisition $toolRequisition)
    {
        return new ToolRequisitionResource($toolRequisition->load(['project', 'requester', 'items.tool', 'approver']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
    
    public function update(Request $request, ToolRequisition $toolRequisition)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Approved,Rejected,Issued,Returned',
            'origin_warehouse_id' => 'required_if:status,Issued|exists:warehouses,id',
            'warehouse_id' => 'required_if:status,Returned|exists:warehouses,id',
            'return_notes' => 'nullable|string',
        ]);

        $oldStatus = $toolRequisition->status;

        if ($oldStatus === $validated['status']) {
            return response()->json(['message' => 'Status tidak berubah'], 200);
        }

        try {
            DB::transaction(function () use ($validated, $toolRequisition, $oldStatus) {
                $dataToUpdate = ['status' => $validated['status']];

                if ($validated['status'] === 'Issued' && is_null($toolRequisition->approved_at)) {
                    $sourceWarehouseId = $validated['origin_warehouse_id'];

                    foreach ($toolRequisition->items as $item) {
                        $location = AssetLocation::where('tool_id', $item->tool_id)
                            ->where('warehouse_id', $sourceWarehouseId)
                            ->lockForUpdate()
                            ->first();

                        if (!$location || $location->quantity < $item->quantity_requested) {
                            throw new \Exception("Stok tidak cukup di Gudang yang dipilih untuk alat: " . $item->tool->name . ". Tersedia: " . ($location->quantity ?? 0));
                        }

                        $location->decrement('quantity', $item->quantity_requested);
                        $location->update(['last_moved_at' => now()]);

                        AssetAssignment::create([
                            'tool_id' => $item->tool_id,
                            'project_id' => $toolRequisition->project_id,
                            'assigned_by' => auth()->id(),
                            'assigned_date' => now(),
                            'notes' => "Issued via TR: {$toolRequisition->tr_number}",
                        ]);
                    }

                    $dataToUpdate['approved_by'] = auth()->id();
                    $dataToUpdate['approved_at'] = now();
                    $dataToUpdate['origin_warehouse_id'] = $sourceWarehouseId;
                } else if ($validated['status'] === 'Returned') {
                    if ($oldStatus !== 'Issued') {
                        throw new \Exception("Hanya permintaan berstatus Issued yang dapat dikembalikan.");
                    }

                    $targetWarehouseId = $validated['warehouse_id'];

                    foreach ($toolRequisition->items as $item) {
                        $location = AssetLocation::firstOrNew([
                            'tool_id' => $item->tool_id,
                            'warehouse_id' => $targetWarehouseId
                        ]);

                        $location->quantity = ($location->quantity ?? 0) + $item->quantity_requested;
                        $location->last_moved_at = now();
                        $location->save();

                        AssetAssignment::where('tool_id', $item->tool_id)
                            ->where('project_id', $toolRequisition->project_id)
                            ->whereNull('returned_date')
                            ->update([
                                    'returned_date' => now(),
                                    'notes' => DB::raw("CONCAT(COALESCE(notes, ''), ' [Returned via TR: {$toolRequisition->tr_number}]')")
                                ]);
                    }

                    $dataToUpdate['returned_at'] = now();
                    $dataToUpdate['received_by'] = auth()->id();

                    if (!empty($validated['return_notes'])) {
                        $existingNotes = $toolRequisition->notes ?? '';
                        $dataToUpdate['notes'] = $existingNotes . "\n[Return Info]: " . $validated['return_notes'];
                    }
                }

                $toolRequisition->update($dataToUpdate);
                $this->generateAndSavePdf($toolRequisition);

                // if ($validated['status'] !== 'Returned') {
                //     $this->generateAndSavePdf($toolRequisition);
                // }
            });

            if ($oldStatus !== $validated['status']) {
                $toolRequisition->load(['requester.fcmTokens', 'receiver.fcmTokens']);
                $recipients = collect();

                if ($validated['status'] === 'Issued') {
                    if ($toolRequisition->requester) {
                        $recipients->push($toolRequisition->requester);
                    }
                } else if ($validated['status'] === 'Returned') {
                    if ($toolRequisition->receiver) {
                        $recipients->push($toolRequisition->receiver);
                    }

                    $logStaffs = User::role('Logistic')->with('fcmTokens')->get();
                    $recipients = $recipients->merge($logStaffs);

                    if ($toolRequisition->requester) {
                        $recipients->push($toolRequisition->requester);
                    }
                }

                $uniqueRecipients = $recipients->unique('id')->filter();

                foreach ($uniqueRecipients as $recipient) {
                    try {
                        $recipient->notify(new AllocationRequestStatusNotification($toolRequisition, 'tool', $validated['status']));
                    } catch (\Exception $e) {
                        \Log::error("Web Notification Fail: " . $e->getMessage());
                    }

                    $tokens = $recipient->fcmTokens->pluck('token')->toArray();

                    if (!empty($tokens)) {
                        $emoji = match ($validated['status']) {
                            'Approved' => '✅',
                            'Rejected' => '❌',
                            'Issued'   => '📦',
                            'Returned' => '↩️',
                            default    => 'ℹ️'
                        };

                        $bodyMessage = "TR {$toolRequisition->tr_number} telah diperbarui menjadi {$validated['status']}.";

                        $notificationPayload = [
                            'title' => "Permintaan Alat {$validated['status']} {$emoji}",
                            'body'  => $bodyMessage,
                        ];

                        $dataPayload = [
                            'type'   => 'tool_requisition',
                            'id'     => (string) $toolRequisition->id,
                            'status' => $validated['status']
                        ];

                        foreach ($tokens as $token) {
                            try {
                                $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                            } catch (\Exception $e) {
                                \Log::warning("FCM Update Fail for User {$recipient->id}: " . $e->getMessage());
                            }
                        }
                    }
                }
            }

            // if ($oldStatus !== $validated['status']) {
            //     $toolRequisition->load(['requester.fcmTokens']);
            //     $recipient = $toolRequisition->requester;

            //     if ($recipient) {
            //         // Notifikasi Web
            //         $recipient->notify(new AllocationRequestStatusNotification($toolRequisition, 'tool', $validated['status']));

            //         // Notifikasi FCM
            //         $tokens = $recipient->fcmTokens->pluck('token')->toArray();

            //         if (!empty($tokens)) {
            //             $emoji = match ($validated['status']) {
            //                 'Approved' => '✅',
            //                 'Rejected' => '❌',
            //                 'Issued' => '📦',
            //                 'Returned' => '↩️',
            //                 default => 'ℹ️'
            //             };

            //             $notificationPayload = [
            //                 'title' => "Permintaan Alat {$validated['status']} {$emoji}",
            //                 'body' => "TR {$toolRequisition->tr_number} telah diperbarui menjadi {$validated['status']}.",
            //             ];

            //             $dataPayload = [
            //                 'type' => 'tool_requisition',
            //                 'id' => (string) $toolRequisition->id,
            //                 'status' => $validated['status']
            //             ];

            //             foreach ($tokens as $token) {
            //                 try {
            //                     $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
            //                 } catch (\Exception $e) {
            //                     \Log::warning("FCM Update Fail: " . $e->getMessage());
            //                 }
            //             }
            //         }
            //     }
            // }

            return new ToolRequisitionResource($toolRequisition->fresh(['approver', 'items.tool', 'project', 'requester']));

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mengupdate status permintaan',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, ToolRequisition $toolRequisition)
    // {
    //     $validated = $request->validate([
    //         'status' => 'required|string|in:Approved,Rejected,Issued,Returned',
    //     ]);

    //     $toolRequisition->update($validated);
    //     return new ToolRequisitionResource($toolRequisition);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    
    public function export(Project $project, ToolRequisition $toolRequisition)
    {
        $path       = $toolRequisition->pdf_path;
        $fileExists = $path && Storage::disk('public')->exists($path);

        $expectedFolder = ($toolRequisition->status === 'Returned') ? 'Bukti_Pengembalian_Alat' : 'Bukti_Peminjaman_Alat';
        $isPathMismatch = $path && !str_contains($path, $expectedFolder);

        if (!$path || $fileExists || $isPathMismatch) {
            try {
                $this->generateAndSavePdf($toolRequisition);
                $toolRequisition->refresh();
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Gagal men-generate PDF secara otomatis.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }
        
        // if (!$path || !$fileExists) {
        //     try {
        //         $this->generateAndSavePdf($toolRequisition);
        //         $toolRequisition->refresh();
        //     } catch (\Exception $e) {
        //         return response()->json([
        //             'message' => 'Gagal men-generate PDF secara otomatis.',
        //             'error' => $e->getMessage(),
        //         ], 500);
        //     }
        // }

        if ($toolRequisition->status === 'Returned') {
            $downloadName = 'Pengembalian_Alat_' . $toolRequisition->tr_number . '.pdf';
        } else {
            $downloadName = 'Permintaan_Alat_' . $toolRequisition->tr_number . '.pdf';
        }

        return Storage::disk('public')->download(
            $toolRequisition->pdf_path,
            $downloadName
        );
    }
    
    // public function export(Project $project, ToolRequisition $toolRequisition)
    // {
    //     if (!$toolRequisition->pdf_path) {
    //         return response()->json(['message' => 'PDF belum digenerate.'], 404);
    //     }

    //     if (!Storage::disk('public')->exists($toolRequisition->pdf_path)) {
    //         return response()->json(['message' => 'File PDF tidak ditemukan di server.'], 404);
    //     }
        
    //     $fileName = 'Permintaan_Alat_' . $toolRequisition->tr_number . '.pdf';

    //     return Storage::disk('public')->download(
    //         $toolRequisition->pdf_path,
    //         $fileName
    //     );
    // }
    
    private function generateAndSavePdf(ToolRequisition $tr)
    {
        $tr->loadMissing(['project', 'items.tool', 'requester']);
        
        if ($tr->status === 'Returned') {
            $viewTemplate = 'pdf.pengembalian_alat';
            $fileName = 'Bukti_Pengembalian_Alat/' . $tr->tr_number . '.pdf';
        } else {
            $viewTemplate = 'pdf.peminjaman_alat';
            $fileName = 'Bukti_Peminjaman_Alat/' . $tr->tr_number . '.pdf';
        }

        // $pdf = Pdf::loadView('pdf.peminjaman_alat', ['data' => $tr]);

        $pdf = Pdf::loadView($viewTemplate, ['data' => $tr]);
        Storage::disk('public')->put($fileName, $pdf->output());

        if ($tr->pdf_path !== $fileName) {
            $tr->update(['pdf_path' => $fileName]);
        }

        return $fileName;
    }
}
