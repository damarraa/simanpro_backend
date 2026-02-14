<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckInRequest;
use App\Http\Requests\CheckOutRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Presence;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Helpers\GeoHelper;
use Illuminate\Support\Facades\File;

class AttendanceController extends Controller
{
    // Jam masuk kantor
    private const OFFICE_START_TIME = '08:15:00';

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Presence::with(['user.department', 'user.office']);

        $isAdminOrHR = false;
        if ($user->roles && $user->roles->pluck('name')->intersect(['Super Admin', 'Admin', 'HR'])->isNotEmpty()) {
            $isAdminOrHR = true;
        }

        if (!$isAdminOrHR) {
            $query->where('user_id', $user->id);
        }

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->whereHas('user', function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('date', $request->month);
        }
        if ($request->has('year') && $request->year != '') {
            $query->whereYear('date', $request->year);
        }
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('date', $request->date);
        }

        $query->orderBy('date', 'desc')->orderBy('created_at', 'desc');
        $presences = $query->paginate($request->per_page ?? 10);

        return AttendanceResource::collection($presences);
    }

    /*
    * Check In
    */
    public function checkIn(CheckInRequest $request)
    {
        $user = $request->user();

        $checkInTime = Carbon::now('Asia/Jakarta');

        if ($user->presences()->today()->exists()) {
            return response()->json(['message' => 'Anda sudah melakukan Check In hari ini.'], 400);
        }

        $isWfh = filter_var($request->is_wfh, FILTER_VALIDATE_BOOLEAN);
        $isOnSite = filter_var($request->is_onsite, FILTER_VALIDATE_BOOLEAN);
        $notes = $request->notes ?? null;

        if ($isOnSite && empty($notes)) {
            return response()->json(['message' => 'Harap isi keterangan proyek/tujuan jika On-Site.'], 422);
        }

        $office = $user->office;
        if (!$office) {
            return response()->json(['message' => 'Akun Anda belum diatur lokasi kantornya. Hubungi Admin.'], 403);
        }

        $distance = GeoHelper::calculateDistance(
            $request->latitude,
            $request->longitude,
            $office->latitude,
            $office->longitude,
        );

        if (!$isWfh && !$isOnSite && $distance > $office->radius_meter) {
            return response()->json([
                'message' => 'Anda berada di luar jangkauan kantor.',
                'distance' => $distance . ' meter',
                'allowed_radius' => $office->radius_meter . ' meter'
            ], 400);
        }

        $scheduleTime = Carbon::parse($checkInTime->toDateString() . ' ' . self::OFFICE_START_TIME, 'Asia/Jakarta');

        $isLate = $checkInTime->gt($scheduleTime);
        $lateMinutes = $isLate ? $checkInTime->diffInMinutes($scheduleTime) : 0;
        
        if ($isOnSite) {
            $isLate = false;
            $lateMinutes = 0;
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $suffix = $isOnSite ? 'SITE' : ($isWfh ? 'WFH' : 'IN');
            $filename = $checkInTime->format('Ymd') . "-{$user->id}-{$suffix}.jpg";
            $photoPath = $this->processImage($request->file('photo'), $filename);
        }

        $presence = Presence::create([
            'user_id' => $user->id,
            'date' => $checkInTime->toDateString(),
            'check_in_time' => $checkInTime->toTimeString(),
            'check_in_lat' => $request->latitude,
            'check_in_long' => $request->longitude,
            'check_in_distance_meter' => $distance,
            'check_in_photo' => $photoPath,
            'is_wfh' => $isWfh,
            'is_onsite' => $isOnSite,
            'notes' => $notes,
            'is_late' => $isLate,
            'late_minutes' => $lateMinutes,
            'status' => $isLate ? 'late' : 'on_time'
        ]);

        return response()->json([
            'message' => 'Check In berhasil!',
            'data' => new AttendanceResource($presence)
        ], 201);
    }

    /**
     * Check out
     */
    public function checkOut(CheckOutRequest $request)
    {
        $user = $request->user();

        $checkOutTime = Carbon::now('Asia/Jakarta');

        $presence = $user->presences()->today()->first();

        if (!$presence) {
            return response()->json(['message' => 'Anda belum melakukan Check In hari ini.'], 400);
        }

        if ($presence->check_out_time) {
            return response()->json(['message' => 'Anda sudah melakukan Check Out sebelumnya.'], 400);
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $filename = $checkOutTime->format('Ymd') . "-{$user->id}-OUT.jpg";
            $photoPath = $this->processImage($request->file('photo'), $filename);
        }

        $presence->update([
            'check_out_time' => $checkOutTime->toTimeString(),
            'check_out_lat' => $request->latitude,
            'check_out_long' => $request->longitude,
            'check_out_photo' => $photoPath,
        ]);

        return response()->json([
            'message' => 'Check Out berhasil! Hati-hati di jalan.',
            'data' => new AttendanceResource($presence)
        ]);
    }

    /**
     * Helper image processing.
     */
    private function processImage($file, $filename)
    {
        $folderName = 'attendance/' . now()->format('Y-m');
        $destinationFolder = public_path("storage/{$folderName}");

        if (!File::exists($destinationFolder)) {
            File::makeDirectory($destinationFolder, 0775, true, true);
        }

        $destinationPath = "{$destinationFolder}/{$filename}";
        $imageType = strtolower($file->getClientOriginalExtension());
        $image = null;

        switch ($imageType) {
            case 'jpg':
            case 'jpeg':
                $image = imagecreatefromjpeg($file->getRealPath());
                break;
            case 'png':
                $image = imagecreatefrompng($file->getRealPath());
                break;
            case 'webp':
                $image = imagecreatefromwebp($file->getRealPath());
                break;
        }

        if ($image) {
            $width = imagesx($image);
            $height = imagesy($image);

            $newWidth = 1080;
            $newHeight = round(($newWidth / $width) * $height);
            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

            if ($imageType == 'png' || $imageType == 'webp') {
                imagealphablending($resizedImage, false);
                imagesavealpha($resizedImage, true);
            }

            imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagejpeg($resizedImage, $destinationPath, 75);

            imagedestroy($image);
            imagedestroy($resizedImage);

            return "{$folderName}/{$filename}";
        }

        return null;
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
}
