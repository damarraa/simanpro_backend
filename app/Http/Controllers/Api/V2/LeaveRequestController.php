<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeaveRequest;
use App\Http\Resources\LeaveRequestResource;
use App\Models\LeaveRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class LeaveRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = LeaveRequest::with('user.department');

        $isAdminOrHR = false;
        if ($user->roles && $user->roles->pluck('name')->intersect(['Super Admin', 'Admin', 'HR'])->isNotEmpty()) {
            $isAdminOrHR = true;
        }

        if (!$isAdminOrHR) {
            $query->where('user_id', $user->id);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('start_date', $request->month);
        }
        if ($request->has('year') && $request->year != '') {
            $query->whereYear('start_date', $request->year);
        }

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->whereHas('user', function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%");
            });
        }

        $query->orderBy('created_at', 'desc');
        $leaves = $query->paginate($request->per_page ?? 10);
        return LeaveRequestResource::collection($leaves);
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
    public function store(StoreLeaveRequest $request)
    {
        $user = $request->user();

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $daysCount = 0;
        $period = CarbonPeriod::create($start, $end);

        foreach ($period as $date) {
            if (!$date->isSunday()) {
                $daysCount++;
            }
        }

        if ($daysCount === 0) {
            return response()->json([
                'message' => 'Pengajuan tidak valid. Rentang tanggal yang dipilih hanya berisi hari libur (Minggu).',
                'errors' => [
                    'start_date' => ['Tanggal yang dipilih adalah hari libur.']
                ]
            ], 422);
        }

        $attachmentPath = $this->handleAttachmentUpload($request, $user);

        $leave = LeaveRequest::create([
            'user_id' => $user->id,
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'days_count' => $daysCount,
            'reason' => $request->reason,
            'attachment_path' => $attachmentPath,
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Pengajuan cuti berhasil dikirim.',
            'data' => $leave
        ], 201);
    }

    /**
     * Approval
     */
    public function approval(Request $request, LeaveRequest $leaveRequest)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:status,rejected|nullable|string'
        ]);

        $leaveRequest->update([
            'status' => $request->status,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'rejection_reason' => $request->status == 'rejected' ? $request->rejection_reason : null
        ]);

        return response()->json([
            'message' => 'Status pengajuan diperbarui.',
            'data' => $leaveRequest
        ]);
    }

    /**
     * Helper file processing
     */
    private function handleAttachmentUpload($request, $user)
    {
        if (!$request->hasFile('attachment')) {
            return null;
        }

        $dateString = now()->format('Y-m');
        $destinationFolder = public_path("storage/attachments/leaves/{$dateString}");

        if (!File::exists($destinationFolder)) {
            File::makeDirectory($destinationFolder, 0775, true, true);
        }

        $file = $request->file('attachment');

        $timestamp = now()->format('YmdHis');
        $ext = $file->getClientOriginalExtension();
        $filename = "{$timestamp}-{$user->id}-LEAVE.{$ext}";

        $file->move($destinationFolder, $filename);

        return "attachments/leaves/{$dateString}/{$filename}";
    }

    /**
     * Display the specified resource.
     */
    public function show(LeaveRequest $leaveRequest)
    {
        $user = request()->user();

        $isAdminOrHR = false;
        if ($user->roles && $user->roles->pluck('name')->intersect(['Super Admin', 'Admin', 'HR'])->isNotEmpty()) {
            $isAdminOrHR = true;
        }

        if ($leaveRequest->user_id !== $user->id && !$isAdminOrHR) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'data' => $leaveRequest->load(['user.department', 'approver'])
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Export PDF.
     */
    public function exportPDF(string $id)
    {
        $leaveRequest = LeaveRequest::with(['user.department', 'approver'])
            ->findOrFail($id);
            
        $user = request()->user();
        $isAdminOrHR = false;

        if ($user->roles && $user->roles->pluck('name')->intersect(['Super Admin', 'Admin', 'HR'])->isNotEmpty()) {
            $isAdminOrHR = true;
        }

        if ($leaveRequest->user_id !== $user->id && !$isAdminOrHR) {
            abort(403, 'Unauthorized action.');
        }
        
        $pdf = Pdf::loadView('pdf.leave_request', compact('leaveRequest'));
        $pdf->setPaper('a4', 'portrait');

        $dateStr = Carbon::parse($leaveRequest->start_date)->format('Ymd');
        $cleanName = preg_replace('/[^A-Za-z0-9\-]/', '_', $leaveRequest->user->name);
        $fileName = "LEAVE-{$dateStr}-{$cleanName}.pdf";

        return $pdf->download($fileName);
    }
}
