<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use App\Http\Resources\MaterialResource;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);
        
        $query = Material::select('id', 'name', 'sku', 'unit', 'is_dpt', 'picture_path', 'supplier_id') // Hanya ambil kolom tabel
            ->with([
                'supplier' => function ($q) {
                    $q->select('id', 'name');
                }
            ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $materials = $query->latest()->paginate($perPage);

        return response()->json([
            'data' => MaterialResource::collection($materials),
            'meta' => [
                'current_page' => $materials->currentPage(),
                'from' => $materials->firstItem(),
                'last_page' => $materials->lastPage(),
                'per_page' => $materials->perPage(),
                'to' => $materials->lastItem(),
                'total' => $materials->total(),
            ],
            'links' => [
                'first' => $materials->url(1),
                'last' => $materials->url($materials->lastPage()),
                'prev' => $materials->previousPageUrl(),
                'next' => $materials->nextPageUrl(),
            ]
        ]);
    }

    // public function index()
    // {
    //     $materials = Material::with('supplier')->paginate();
    //     return MaterialResource::collection($materials);
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage. v1
     */
    // public function store(StoreMaterialRequest $request)
    // {
    //     $material = Material::create($request->validate());

    //     return (new MaterialResource($material->load('supplier')))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Store a newly created resource in storage with Intervention. v2
     */
    public function store(StoreMaterialRequest $request)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('picture')) {
            $validatedData['picture_path'] = $this->processAndUploadImage(
                $request->file('picture'),
                $validatedData['sku']
            );
        }

        $material = Material::create($validatedData);

        return (new MaterialResource($material->load('supplier')))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    // public function store(StoreMaterialRequest $request): \Illuminate\Http\JsonResponse
    // {
    //     $validatedData = $request->validated();

    //     if ($request->hasFile('picture')) {
    //         $file = $request->file('picture');
    //         $fileName = $validatedData['sku'] . '-' . Str::random(10) . '.jpg';
    //         $directory = 'material-pictures';
    //         $path = $directory . '/' . $fileName;

    //         $processedImage = Image::read($file)
    //             ->scale(width: 1080)
    //             ->toJpeg(quality: 75);

    //         Storage::disk('public')->put($path, $processedImage);
    //         $validatedData['picture_path'] = $path;
    //     }

    //     $material = Material::create($validatedData);

    //     return (new MaterialResource($material->load('supplier')))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Display the specified resource.
     */
    public function show(Material $material)
    {
        return new MaterialResource($material->load('supplier'));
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
    public function update(UpdateMaterialRequest $request, Material $material)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('picture')) {
            if ($material->picture_path) {
                $this->deleteFile($material->picture_path);
            }

            $sku = $validatedData['sku'] ?? $material->sku;

            $validatedData['picture_path'] = $this->processAndUploadImage(
                $request->file('picture'),
                $sku
            );
        }

        $material->update($validatedData);

        return new MaterialResource($material->load('supplier'));
    }

    // public function update(UpdateMaterialRequest $request, Material $material)
    // {
    //     $validatedData = $request->validated();

    //     if ($request->hasFile('picture')) {
    //         if ($material->picture_path) {
    //             Storage::disk('public')->delete($material->picture_path);
    //         }

    //         $file = $request->file('picture');
    //         $fileName = $validatedData['sku'] . '-' . Str::random(10) . '.jpg';
    //         $directory = 'material-pictures';
    //         $path = $directory . '/' . $fileName;

    //         $processedImage = Image::read($file)
    //             ->scale(width: 1080)
    //             ->toJpeg(quality: 75);

    //         Storage::disk('public')
    //             ->put($path, (string) $processedImage);

    //         $validatedData['picture_path'] = $path;
    //     }

    //     $material->update($validatedData);
    //     return new MaterialResource($material->load('supplier'));
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Material $material)
    {
        $this->authorize('delete', $material);
        $material->delete();
        return response()->noContent();
    }
    
    private function processAndUploadImage($file, $sku)
    {
        $safeSku = str_replace(['/', '\\', ' '], '-', $sku);
        $fileName = "{$safeSku}-" . Str::random(10) . '.jpg';
        $directory = 'material-pictures';

        $destinationFolder = public_path("storage/{$directory}");
        $this->ensureDirectoryExists($destinationFolder);

        $destinationPath = "{$destinationFolder}/{$fileName}";

        if ($this->resizeAndSaveImage($file, $destinationPath)) {
            return "{$directory}/{$fileName}";
        }

        return null;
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
