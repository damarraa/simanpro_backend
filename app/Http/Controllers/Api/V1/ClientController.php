<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $query = Client::select('id', 'client_name', 'client_contact_person', 'client_phone', 'logo_path');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                    ->orWhere('client_contact_person', 'like', "%{$search}%");
            });
        }

        $clients = $query->latest()->paginate($perPage);
        
        return response()->json([
            'data' => ClientResource::collection($clients),
            'meta' => [
                'current_page' => $clients->currentPage(),
                'from' => $clients->firstItem(),
                'last_page' => $clients->lastPage(),
                'per_page' => $clients->perPage(),
                'to' => $clients->lastItem(),
                'total' => $clients->total(),
            ],
            'links' => [
                'first' => $clients->url(1),
                'last' => $clients->url($clients->lastPage()),
                'prev' => $clients->previousPageUrl(),
                'next' => $clients->nextPageUrl(),
            ]
        ]);
    }

    // public function index()
    // {
    //     $clients = Client::all();
    //     return ClientResource::collection($clients);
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
    public function store(StoreClientRequest $request)
    {
        // $client = Client::create($request->validated());
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $this->compressAndUploadLogo(
                $request->file('logo'),
                $request->client_name
            );
        }

        $client = Client::create($data);

        return (new ClientResource($client))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        return new ClientResource($client);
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
    public function update(UpdateClientRequest $request, Client $client)
    {
        // $client->update($request->validated());
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($client->logo_path && File::exists(public_path("storage/{$client->logo_path}"))) {
                File::delete(public_path("storage/{$client->logo_path}"));
            }

            $data['logo_path'] = $this->compressAndUploadLogo(
                $request->file('logo'),
                $request->client_name ?? $client->client_name
            );
        }

        $client->update($data);

        return new ClientResource($client);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        $this->authorize('delete', $client);

        $client->delete();

        return response()->noContent();
    }
    
    private function compressAndUploadLogo(UploadedFile $file, string $clientName): ?string
    {
        // Bersihkan nama client untuk jadi nama file
        $safeName = Str::slug($clientName);
        $timestamp = now()->format('YmdHis');
        $filename = "{$safeName}-logo-{$timestamp}.jpg"; // Selalu convert ke JPG sesuai logic kamu

        // Folder penyimpanan (sesuaikan path public/storage)
        $destinationFolder = public_path('storage/clients/logos');

        if (!File::exists($destinationFolder)) {
            File::makeDirectory($destinationFolder, 0775, true, true);
        }

        $destinationPath = "{$destinationFolder}/{$filename}";
        $imageType = strtolower($file->getClientOriginalExtension());
        $image = null;

        // Create Image Resource dari GD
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
            $width     = imagesx($image);
            $height    = imagesy($image);

            // Resize Logic (Max width 1080, aspect ratio terjaga)
            // Jika gambar asli lebih kecil dari 1080, jangan di-upscale (opsional, tapi recommended)
            $newWidth  = $width > 1080 ? 1080 : $width;
            $newHeight = round(($newWidth / $width) * $height);

            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

            // Handle transparansi untuk PNG/WebP sebelum convert ke JPG (agar background tidak hitam)
            $whiteBackground = imagecolorallocate($resizedImage, 255, 255, 255);
            imagefill($resizedImage, 0, 0, $whiteBackground);

            imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            // Simpan sebagai JPG dengan kualitas 75
            imagejpeg($resizedImage, $destinationPath, 75);

            // Cleanup memory
            imagedestroy($image);
            imagedestroy($resizedImage);

            // Return path relative untuk disimpan di database
            return "clients/logos/{$filename}";
        }

        return null;
    }
}
