<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Http\Resources\VehicleResource;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $query = Vehicle::select(
            'id',
            'name',
            'vehicle_type',
            'merk',
            'model',
            'license_plate',
            'status'
        );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('license_plate', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->latest()->paginate($perPage);

        return response()->json([
            'data' => VehicleResource::collection($vehicles),
            'meta' => [
                'current_page' => $vehicles->currentPage(),
                'from' => $vehicles->firstItem(),
                'last_page' => $vehicles->lastPage(),
                'per_page' => $vehicles->perPage(),
                'to' => $vehicles->lastItem(),
                'total' => $vehicles->total(),
            ],
            'links' => [
                'first' => $vehicles->url(1),
                'last' => $vehicles->url($vehicles->lastPage()),
                'prev' => $vehicles->previousPageUrl(),
                'next' => $vehicles->nextPageUrl(),
            ]
        ]);
    }

    /**
     * Check availability vehicles.
     */
    public function checkAvailability(Vehicle $vehicle)
    {
        return response()->json([
            'status' => $vehicle->status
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
    public function store(StoreVehicleRequest $request)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('picture')) {
            $validatedData['picture_path'] = $this->processAndUploadImage(
                $request->file('picture'),
                $validatedData['license_plate']
            );
        }

        if ($request->hasFile('document')) {
            $validatedData['docs_path'] = $this->processAndUploadDocument(
                $request->file('document'),
                $validatedData['license_plate']
            );
        }

        $vehicle = Vehicle::create($validatedData);

        return (new VehicleResource($vehicle->load('pic')))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle)
    {
        return new VehicleResource($vehicle->load('pic'));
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
    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        $validatedData = $request->validated();

        $licensePlate = $validatedData['license_plate'] ?? $vehicle->license_plate;

        if ($request->hasFile('picture')) {
            if ($vehicle->picture_path) {
                $this->deleteFile($vehicle->picture_path);
            }

            $validatedData['picture_path'] = $this->processAndUploadImage(
                $request->file('picture'),
                $licensePlate
            );
        }

        if ($request->hasFile('document')) {
            if ($vehicle->docs_path) {
                $this->deleteFile($vehicle->docs_path);
            }

            $validatedData['docs_path'] = $this->processAndUploadDocument(
                $request->file('document'),
                $licensePlate
            );
        }

        $vehicle->update($validatedData);
        return new VehicleResource($vehicle->load('pic'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        $this->authorize('delete', $vehicle);
        $vehicle->delete();
        return response()->noContent();
    }

    private function processAndUploadImage($file, $toolCode)
    {
        $safeToolCode = str_replace(['/', '\\', ' '], '-', $toolCode);
        $fileName = "{$safeToolCode}-" . Str::random(10) . '.jpg';
        $directory = 'tool-pictures';

        $destinationFolder = public_path("storage/{$directory}");
        $this->ensureDirectoryExists($destinationFolder);

        $destinationPath = "{$destinationFolder}/{$fileName}";

        if ($this->resizeAndSaveImage($file, $destinationPath)) {
            return "{$directory}/{$fileName}";
        }

        return null;
    }

    private function processAndUploadDocument($file, $licensePlate)
    {
        $safePlate = str_replace(['/', '\\', ' '], '-', $licensePlate);
        $extension = $file->getClientOriginalExtension();

        $fileName = "DOC-{$safePlate}-" . Str::random(10) . '.' . $extension;
        $directory = 'vehicle-documents';
        $destinationFolder = public_path("storage/{$directory}");

        $this->ensureDirectoryExists($destinationFolder);
        $file->move($destinationFolder, $fileName);

        return "{$directory}/{$fileName}";
    }

    private function resizeAndSaveImage($file, $destinationPath)
    {
        $imageType = strtolower($file->getClientOriginalExtension());
        $image = match ($imageType) {
            'jpg', 'jpeg' => imagecreatefromjpeg($file->getRealPath()),
            'png' => imagecreatefrompng($file->getRealPath()),
            'webp' => imagecreatefromwebp($file->getRealPath()),
            default => null,
        };

        if (!$image)
            return false;

        $width = imagesx($image);
        $height = imagesy($image);
        $newWidth = 1080;
        $newHeight = round(($newWidth / $width) * $height);

        $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        $result = imagejpeg($resizedImage, $destinationPath, 75);

        imagedestroy($image);
        imagedestroy($resizedImage);

        return $result;
    }

    private function deleteFile($path)
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function ensureDirectoryExists($path)
    {
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true, true);
        }
    }
}
