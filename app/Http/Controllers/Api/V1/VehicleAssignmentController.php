<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBulkVehicleAssignmentRequest;
use App\Http\Requests\StoreVehicleAssignmentRequest;
use App\Http\Requests\UpdateVehicleAssignmentRequest;
use App\Http\Resources\VehicleAssignmentResource;
use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use App\Models\VehicleRequisition;
use App\Models\VehicleRequisitionItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VehicleAssignmentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Menampilkan semua penugasan dan bisa difilter per kendaraan jika
     * model $vehicle diberikan oleh route nested.
     */
    public function index(Request $request, Vehicle $vehicle = null)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 15);

        $query = VehicleAssignment::with([
            'vehicle:id,name,license_plate',
            'project:id,job_name',
            'driver:id,name'
        ]);

        if ($vehicle) {
            $this->authorize('view', $vehicle);
            $query->where('vehicle_id', $vehicle->id);
        } else {
            $this->authorize('viewAny', VehicleAssignment::class);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('vehicle', function ($subQ) use ($search) {
                    $subQ->where('name', 'like', "%{$search}%")
                        ->orWhere('license_plate', 'like', "%{$search}%");
                })
                    ->orWhereHas('project', function ($subQ) use ($search) {
                        $subQ->where('job_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('driver', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $assignments = $query->latest('start_datetime')->paginate($perPage);

        return response()->json([
            'data' => VehicleAssignmentResource::collection($assignments),
            'meta' => [
                'current_page' => $assignments->currentPage(),
                'from' => $assignments->firstItem(),
                'last_page' => $assignments->lastPage(),
                'per_page' => $assignments->perPage(),
                'to' => $assignments->lastItem(),
                'total' => $assignments->total(),
            ],
            'links' => [
                'first' => $assignments->url(1),
                'last' => $assignments->url($assignments->lastPage()),
                'prev' => $assignments->previousPageUrl(),
                'next' => $assignments->nextPageUrl(),
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehicleAssignmentRequest $request, Vehicle $vehicle)
    {
        $validatedData = $request->validated();
        $validatedData['vehicle_id'] = $vehicle->id;

        $assignment = DB::transaction(function () use ($validatedData) {
            $newAssignment = VehicleAssignment::create($validatedData);

            if (!empty($validatedData['vehicle_requisition_id'])) {
                $requisition = VehicleRequisition::find($validatedData['vehicle_requisition_id']);

                if ($requisition && $requisition->status === 'Pending') {
                    $requisition->update([
                        'status' => 'Issued',
                        'approved_by' => auth()->id(),
                        'approved_at' => now(),
                    ]);

                    if (method_exists($this, 'generateAndSavePdf')) {
                        $this->generateAndSavePdf($requisition);
                    }
                }
            }

            $vehicle = Vehicle::find($validatedData['vehicle_id']);
            if ($vehicle) {
                $vehicle->update(['status' => 'In Use']);
            }

            return $newAssignment;
        });

        return (new VehicleAssignmentResource($assignment->load(['vehicle', 'project', 'user'])))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function storeBulk(StoreBulkVehicleAssignmentRequest $request)
    {
        $validatedData = $request->validated();
        $assignmentsData = $validatedData['assignments'];

        $firstItem = VehicleRequisitionItem::find($assignmentsData[0]['vehicle_requisition_item_id']);
        if (!$firstItem) {
            return response()->json(['message' => 'Invalid requisition item ID'], 422);
        }
        $parentRequisitionId = $firstItem->vehicle_requisition_id;

        DB::transaction(function () use ($assignmentsData, $parentRequisitionId) {
            foreach ($assignmentsData as $assignmentData) {
                VehicleAssignment::create([
                    'vehicle_requisition_id' => $parentRequisitionId,
                    'project_id' => $assignmentData['project_id'],
                    'vehicle_id' => $assignmentData['vehicle_id'],
                    'user_id' => $assignmentData['user_id'],
                    'start_datetime' => $assignmentData['start_datetime'],
                    'start_odometer' => $assignmentData['start_odometer'],
                ]);

                Vehicle::where('id', $assignmentData['vehicle_id'])->update(['status' => 'In Use']);
            }

            $requisition = VehicleRequisition::find($parentRequisitionId);

            if ($requisition && $requisition->status === 'Pending') {
                $requisition->update([
                    'status' => 'Issued',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);

                $this->generateAndSavePdf($requisition);
            }
        });

        return response()->json([
            'message' => 'Semua kendaraan berhasil ditugaskan.',
        ], Response::HTTP_CREATED);
    }

    public function byProject($projectId)
    {
        $this->authorize('viewAny', VehicleAssignment::class);

        $assignments = VehicleAssignment::with(['vehicle', 'driver'])
            ->select('vehicle_assignments.*')
            ->where('project_id', $projectId)
            ->distinct()
            ->latest()
            ->paginate();

        return VehicleAssignmentResource::collection($assignments);
    }

    /**
     * Display the specified resource.
     */
    public function show(VehicleAssignment $vehicleAssignment)
    {
        return new VehicleAssignmentResource($vehicleAssignment->load(['vehicle', 'project', 'driver']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    public function update(UpdateVehicleAssignmentRequest $request, VehicleAssignment $vehicleAssignment)
    {
        $this->authorize('update', $vehicleAssignment);
        $validatedData = $request->validated();

        $assignment = DB::transaction(function () use ($vehicleAssignment, $validatedData) {
            if (!empty($validatedData['end_datetime'])) {
                $validatedData['received_by'] = auth()->id();
            }

            $vehicleAssignment->update($validatedData);

            if (!empty($validatedData['end_datetime'])) {
                $vehicle = Vehicle::find($vehicleAssignment->vehicle_id);
                if ($vehicle) {
                    $vehicle->update(['status' => 'Available']);
                }

                $requisitionId = $vehicleAssignment->vehicle_requisition_id;
                if ($requisitionId) {
                    $requisition = VehicleRequisition::find($requisitionId);

                    if ($requisition && $requisition->status === 'Issued') {
                        $pendingAssignments = VehicleAssignment::where('vehicle_requisition_id', $requisitionId)
                            ->whereNull('end_datetime')
                            ->count();

                        if ($pendingAssignments === 0) {
                            $requisition->update(['status' => 'Returned']);
                        }
                    }
                }

                $this->generateReturnPdf($vehicleAssignment);
            }

            return $vehicleAssignment;
        });

        return new VehicleAssignmentResource($assignment->load(['vehicle', 'project', 'driver', 'receiver']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleAssignment $vehicleAssignment)
    {
        $this->authorize('delete', $vehicleAssignment);
        $vehicleAssignment->delete();
        return response()->noContent();
    }

    public function export(VehicleAssignment $vehicleAssignment)
    {
        $path = $vehicleAssignment->return_pdf_path;
        $fileExists = $path && Storage::disk('public')->exists($path);

        if (!$path || !$fileExists) {
            try {
                $this->generateReturnPdf($vehicleAssignment);
                $vehicleAssignment->refresh();
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Gagal men-generate PDF Pengembalian.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }

        $vrNumber = $vehicleAssignment->vehicleRequisition->vr_number ?? 'NO-VR';
        $plate = Str::slug($vehicleAssignment->vehicle->license_plate ?? 'NO-PLAT');
        $downloadName = "RET-{$vrNumber}-{$plate}.pdf";

        return Storage::disk('public')->download(
            $vehicleAssignment->return_pdf_path,
            $downloadName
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
    }

    private function generateReturnPdf(VehicleAssignment $assignment)
    {
        $assignment->loadMissing(['vehicle', 'project', 'driver', 'receiver', 'vehicleRequisition']);
        $pdf = Pdf::loadView('pdf.pengembalian_kendaraan', ['data' => $assignment]);

        $vrNumber = $assignment->vehicleRequisition->vr_number ?? 'NO-VR';
        $plate = str_replace(' ', '', $assignment->vehicle->license_plate);
        $fileName = "Bukti_Pengembalian/{$vrNumber}_{$plate}.pdf";

        Storage::disk('public')->put($fileName, $pdf->output());

        if ($assignment->return_pdf_path !== $fileName) {
            $assignment->update(['return_pdf_path' => $fileName]);
        }

        return $fileName;
    }
}
