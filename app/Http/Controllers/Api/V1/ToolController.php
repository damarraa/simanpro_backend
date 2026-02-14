<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreToolRequest;
use App\Http\Requests\UpdateToolRequest;
use App\Http\Resources\ToolResource;
use App\Models\Tool;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;

class ToolController extends Controller
{
    use AuthorizesRequests;
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $query = Tool::select(
            'id',
            'name',
            'tool_code',
            'brand',
            'condition',
            'picture_path',
            'created_at',
            'updated_at'
        );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('tool_code', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $tools = $query->latest()->paginate($perPage);

        return response()->json([
            'data' => ToolResource::collection($tools),
            'meta' => [
                'current_page' => $tools->currentPage(),
                'from' => $tools->firstItem(),
                'last_page' => $tools->lastPage(),
                'per_page' => $tools->perPage(),
                'to' => $tools->lastItem(),
                'total' => $tools->total(),
            ],
            'links' => [
                'first' => $tools->url(1),
                'last' => $tools->url($tools->lastPage()),
                'prev' => $tools->previousPageUrl(),
                'next' => $tools->nextPageUrl(),
            ]
        ]);
    }

    // public function index()
    // {
    //     $tools = Tool::paginate();
    //     return ToolResource::collection($tools);
    // }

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
    public function store(StoreToolRequest $request): \Illuminate\Http\JsonResponse
    {
        $validatedData = $request->validated();

        if ($request->hasFile('picture')) {
            $validatedData['picture_path'] = $this->processAndUploadImage(
                $request->file('picture'),
                $validatedData['tool_code']
            );
        }

        $tool = Tool::create($validatedData);

        return (new ToolResource($tool))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    // public function store(StoreToolRequest $request): \Illuminate\Http\JsonResponse
    // {
    //     $validatedData = $request->validated();

    //     if ($request->hasFile('picture')) {
    //         $file = $request->file('picture');
    //         $fileName = $validatedData['tool_code'] . '-' . Str::random(10) . '.jpg';
    //         $directory = 'tool-pictures';
    //         $path = $directory . '/' . $fileName;

    //         $processedImage = Image::read($file)
    //             ->scale(width: 1080)
    //             ->toJpeg(quality: 75);

    //         Storage::disk('public')->put($path, $processedImage);
    //         $validatedData['picture_path'] = $path;
    //     }

    //     $tool = Tool::create($validatedData);

    //     return (new ToolResource($tool))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Display the specified resource.
     */
    public function show(Tool $tool)
    {
        return new ToolResource($tool);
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
    public function update(UpdateToolRequest $request, Tool $tool)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('picture')) {
            if ($tool->picture_path) {
                $this->deleteFile($tool->picture_path);
            }

            $toolCode = $validatedData['tool_code'] ?? $tool->tool_code;

            $validatedData['picture_path'] = $this->processAndUploadImage(
                $request->file('picture'),
                $toolCode
            );
        }

        $tool->update($validatedData);
        return new ToolResource($tool);
    }

    // public function update(UpdateToolRequest $request, Tool $tool)
    // {
    //     $validatedData = $request->validated();

    //     if ($request->hasFile('picture')) {
    //         if ($tool->picture_path) {
    //             Storage::disk('public')->delete($tool->picture_path);
    //         }

    //         $file = $request->file('picture');
    //         $fileName = $validatedData['tool_code'] . '-' . Str::random(10) . '.jpg';
    //         $directory = 'tool-pictures';
    //         $path = $directory . '/' . $fileName;

    //         $processedImage = Image::read($file)
    //             ->scale(width: 1080)
    //             ->toJpeg(quality: 75);

    //         Storage::disk('public')
    //             ->put($path, (string) $processedImage);

    //         $validatedData['picture_path'] = $path;
    //     }

    //     $tool->update($validatedData);
    //     return new ToolResource($tool);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tool $tool)
    {
        $this->authorize('delete', $tool);
        $tool->delete();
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
