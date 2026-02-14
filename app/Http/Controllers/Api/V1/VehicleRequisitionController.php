<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVehicleRequisitionRequest;
use App\Http\Resources\VehicleRequisitionResource;
use App\Models\Project;
use App\Models\User;
use App\Models\VehicleRequisition;
use App\Notifications\AllocationRequestStatusNotification;
use App\Notifications\NewAllocationRequestNotification;
use App\Services\FcmService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class VehicleRequisitionController extends Controller
{
    protected $fcmService;

    public function __construct(FcmService $fcmService)
    {
        $this->fcmService = $fcmService;
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $requisitions = VehicleRequisition::with(['requester', 'project', 'items.vehicle', 'approver'])
            ->visibleTo($request->user())
            ->latest()
            ->paginate();

        return VehicleRequisitionResource::collection($requisitions);
    }

    // public function index()
    // {
    //     $requisitions = VehicleRequisition::with(['requester', 'project', 'items.vehicle'])
    //         ->latest()
    //         ->paginate();
    //     // $requisitions = VehicleRequisition::with(['project', 'requester', 'items.vehicle'])->latest()->get();
    //     return VehicleRequisitionResource::collection($requisitions);
    // }

    /**
     * Sebuah Proyek memiliki banyak Permintaan Kendaraan.
     */
    public function indexByProject(Project $project)
    {
        $requisitions = $project->vehicleRequisitions()
            ->with(['project', 'requester', 'items.vehicle'])
            // ->with(['project', 'requestedBy'])
            ->latest()
            ->get();

        return VehicleRequisitionResource::collection($requisitions);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    
    public function store(StoreVehicleRequisitionRequest $request)
    {
        $validatedData = $request->validated();

        try {
            $vehicleRequisition = DB::transaction(function () use ($validatedData) {
                $prefix       = 'VR';
                $datePrefix   = Carbon::now()->format('Ym');
                $count        = VehicleRequisition::where('vr_number', 'like', "{$prefix}-{$datePrefix}-%")->count();
                $nextNumber   = $count + 1;
                $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                $vrNumber     = "{$prefix}-{$datePrefix}-{$paddedNumber}";

                $vr = VehicleRequisition::create([
                    'vr_number'    => $vrNumber,
                    'project_id'   => $validatedData['project_id'],
                    'request_date' => $validatedData['request_date'],
                    'notes'        => $validatedData['notes'] ?? null,
                    'status'       => 'Pending',
                    'requested_by' => auth()->id(),
                ]);

                $vr->items()->createMany($validatedData['items']);

                $vr->load(['project', 'items.vehicle', 'requester']);
                $pdf      = Pdf::loadView('pdf.permintaan_kendaraan', ['data' => $vr]);
                $fileName = 'Bukti_Permintaan_Kendaraan/' . $vrNumber . '.pdf';

                Storage::disk('public')->put($fileName, $pdf->output());
                $vr->update(['pdf_path' => $fileName]);

                return $vr;
            });
            
            $recipients = User::role('Logistic')->with('fcmTokens')->get();

            if ($recipients->isNotEmpty()) {
                // Notifikasi Web
                Notification::send($recipients, new NewAllocationRequestNotification($vehicleRequisition, 'vehicle'));

                // Notifikasi FCM
                $notificationPayload = [
                    'title' => 'Permintaan Kendaraan Baru 🚗',
                    'body'  => "No: {$vehicleRequisition->vr_number} di Project {$vehicleRequisition->project->job_name}",
                ];

                $dataPayload = [
                    'type'   => 'vehicle_requisition',
                    'id'     => (string) $vehicleRequisition->id,
                    'action' => 'review'
                ];

                foreach ($recipients as $user) {
                    $tokens = $user->fcmTokens->pluck('token')->toArray();
                    
                    if (!empty($tokens)) {
                        foreach ($tokens as $token) {
                            try {
                                $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                            } catch (\Exception $e) {
                                \Log::warning("FCM Vehicle Fail to {$user->name}: " . $e->getMessage());
                            }
                        }
                    }
                }
            }
            
            // $recipients = User::role('Logistic')->get();
            // if ($recipients->isNotEmpty()) {
            //     Notification::send($recipients, new NewAllocationRequestNotification($vehicleRequisition, 'vehicle'));
            // }

            return (new VehicleRequisitionResource($vehicleRequisition))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);

        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to create vehicle requisition',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(StoreVehicleRequisitionRequest $request)
    // {
    //     $validatedData = $request->validated();

    //     $vehicleRequisition = DB::transaction(function () use ($validatedData) {
    //         $prefix = 'VR';
    //         $datePrefix = Carbon::now()->format('Ym');
    //         $count = VehicleRequisition::where('vr_number', 'like', "{$prefix}-{$datePrefix}-%")->count();
    //         $nextNumber = $count + 1;
    //         $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    //         $vrNumber = "{$prefix}-{$datePrefix}-{$paddedNumber}";

    //         $vr = VehicleRequisition::create([
    //             'vr_number' => $vrNumber,
    //             'project_id' => $validatedData['project_id'],
    //             'request_date' => $validatedData['request_date'],
    //             'notes' => $validatedData['notes'] ?? null,
    //             'status' => 'Pending',
    //             'requested_by' => auth()->id(),
    //         ]);

    //         $vr->items()->createMany($validatedData['items']);

    //         return $vr;
    //     });

    //     return (new VehicleRequisitionResource($vehicleRequisition->load(['project', 'items.vehicle'])))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Display the specified resource.
     */
    public function show(VehicleRequisition $vehicleRequisition)
    {
        return new VehicleRequisitionResource($vehicleRequisition->load(['project', 'requester', 'items.vehicle', 'approver']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
    
    public function update(Request $request, VehicleRequisition $vehicleRequisition)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Approved,Rejected,Issued,Returned',
        ]);
        
        $oldStatus = $vehicleRequisition->status;

        DB::transaction(function () use ($validated, $vehicleRequisition) {
            $dataToUpdate = [
                'status' => $validated['status'],
            ];

            if ($validated['status'] === 'Issued' && is_null($vehicleRequisition->approved_at)) {
                $dataToUpdate['approved_by'] = auth()->id();
                $dataToUpdate['approved_at'] = now();
            }

            $vehicleRequisition->update($dataToUpdate);
            $this->generateAndSavePdf($vehicleRequisition);
        });
        
        if ($oldStatus !== $validated['status']) {
            $vehicleRequisition->load(['requester.fcmTokens']);
            $recipient = $vehicleRequisition->requester;

            if ($recipient) {
                // Notifikasi Web
                $recipient->notify(new AllocationRequestStatusNotification($vehicleRequisition, 'vehicle', $validated['status']));

                // Notifikasi FCM
                $tokens = $recipient->fcmTokens->pluck('token')->toArray();

                if (!empty($tokens)) {
                    $emoji = match ($validated['status']) {
                        'Approved' => '✅',
                        'Rejected' => '❌',
                        'Issued'   => '🚚',
                        'Returned' => '🅿️', 
                        default    => 'ℹ️'
                    };

                    $notificationPayload = [
                        'title' => "Permintaan Kendaraan {$validated['status']} {$emoji}",
                        'body'  => "VR {$vehicleRequisition->vr_number} telah diperbarui menjadi {$validated['status']}.",
                    ];

                    $dataPayload = [
                        'type'   => 'vehicle_requisition',
                        'id'     => (string) $vehicleRequisition->id,
                        'status' => $validated['status']
                    ];

                    foreach ($tokens as $token) {
                        try {
                            $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                        } catch (\Exception $e) {
                            \Log::warning("FCM Vehicle Update Fail: " . $e->getMessage());
                        }
                    }
                }
            }
        }
        
        // if ($oldStatus !== $validated['status']) {
        //     $vehicleRequisition->load('requester');
        //     $recipient = $vehicleRequisition->requester;

        //     if ($recipient) {
        //         $recipient->notify(new AllocationRequestStatusNotification($vehicleRequisition, 'vehicle', $validated['status']));
        //     }
        // }

        return new VehicleRequisitionResource(
            $vehicleRequisition->fresh(['approver', 'project', 'items.vehicle', 'requester'])
        );
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, VehicleRequisition $vehicleRequisition)
    // {
    //     $validated = $request->validate([
    //         'status' => 'required|string|in:Approved,Rejected,Issued,Returned',
    //     ]);

    //     $vehicleRequisition->update($validated);

    //     return new VehicleRequisitionResource($vehicleRequisition);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    
    public function export(Project $project, VehicleRequisition $vehicleRequisition)
    {
        $path       = $vehicleRequisition->pdf_path;
        $fileExists = $path && Storage::disk('public')->exists($path);

        if (! $path || ! $fileExists) {
            try {
                $this->generateAndSavePdf($vehicleRequisition);
                $vehicleRequisition->refresh();
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Gagal men-generate PDF secara otomatis.',
                    'error'   => $e->getMessage(),
                ], 500);
            }
        }

        // Sampai di sini, file dipastikan ADA. Lanjut download.
        $fileName = 'Permintaan_Kendaraan_' . $vehicleRequisition->vr_number . '.pdf';

        return Storage::disk('public')->download(
            $vehicleRequisition->pdf_path,
            $fileName
        );
    }

    private function generateAndSavePdf(VehicleRequisition $vr)
    {
        $vr->loadMissing(['project', 'items.vehicle', 'requester', 'approver']);
        $pdf = Pdf::loadView('pdf.permintaan_kendaraan', ['data' => $vr]);
        $fileName = 'Bukti_Permintaan_Kendaraan/' . $vr->vr_number . '.pdf';

        Storage::disk('public')->put($fileName, $pdf->output());
        if ($vr->pdf_path !== $fileName) {
            $vr->update(['pdf_path' => $fileName]);
        }

        return $fileName;
    }
}
