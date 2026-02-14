<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')->get();
        return UserResource::collection($users);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Updated 20112025
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $fileName = 'profile-' . Str::random(10) . '.jpg';
            $destinationPath = public_path('/storage/user-profiles/');

            // File::ensureDirectoryExists($destinationPath);

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }

            Image::read($file)
                ->scale(width: 500)
                ->toJpeg(quality: 75)
                ->save($destinationPath . '/' . $fileName);

            $validatedData['profile_picture'] = '/storage/user-profiles/' . $fileName;
        }

        if ($request->filled('signature')) {
            $base64_image = $request->input('signature');

            if (Str::contains($base64_image, 'base64')) {
                $fileName = 'signature-' . Str::random(10) . '.png';
                $destinationPath = public_path('/storage/user-signatures/');

                // File::ensureDirectoryExists($destinationPath);

                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true, true);
                }

                Image::read($base64_image)
                    ->toPng()
                    ->save($destinationPath . '/' . $fileName);

                $validatedData['signature'] = '/storage/user-signatures/' . $fileName;
            }
        }

        $validatedData['password'] = Hash::make($validatedData['password']);

        $user = User::create($validatedData);

        // Cek permission roles
        if (isset($validatedData['roles'])) {
            $user->syncRoles($validatedData['roles']);
        }

        return (new UserResource($user->load('roles')))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
    
    /**
     * Original
     * Store a newly created resource in storage.
     */
    // public function store(StoreUserRequest $request)
    // {
    //     $validatedData = $request->validated();

    //     if ($request->hasFile('profile_picture')) {
    //         $file = $request->file('profile_picture');
    //         $fileName = 'profile-' . Str::random(10) . '.jpg';
    //         $path = 'user-profiles/' . $fileName;

    //         $processedImage = Image::read($file)
    //             ->scale(width: 500)
    //             ->toJpeg(quality: 75);

    //         Storage::disk('public')->put($path, (string) $processedImage);
    //         $validatedData['profile_picture'] = $path;
    //     }

    //     if ($request->filled('signature')) {
    //         $base64_image = $request->input('signature');
    //         $fileName = 'signature-' . Str::random(10) . '.png';
    //         $path = 'user-signatures/' . $fileName;

    //         $processedImage = Image::read($base64_image)
    //             ->toPng();

    //         Storage::disk('public')->put($path, (string) $processedImage);
    //         $validatedData['signature'] = $path;
    //     }

    //     $validatedData['password'] = Hash::make($validatedData['password']);
    //     $user = User::create($validatedData);
    //     $user->syncRoles($validatedData['roles']);

    //     return (new UserResource($user->load('roles')))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return new UserResource($user->load('roles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Updated 20112025
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture && File::exists(public_path($user->profile_picture))) {
                File::delete(public_path($user->profile_picture));
            }

            $file = $request->file('profile_picture');
            $fileName = 'profile-' . Str::random(10) . '.jpg';
            $destinationPath = public_path('/storage/user-profiles/');

            // File::ensureDirectoryExists($destinationPath);

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }

            Image::read($file)
                ->scale(width: 500)
                ->toJpeg(quality: 75)
                ->save($destinationPath . '/' . $fileName);

            $validatedData['profile_picture'] = '/storage/user-profiles/' . $fileName;
        }

        if ($request->filled('signature')) {
            if (Str::startsWith($request->input('signature'), 'data:image')) {
                if ($user->signature && File::exists(public_path($user->signature))) {
                    File::delete(public_path($user->signature));
                }

                $base64_image = $request->input('signature');
                $fileName = 'signature-' . Str::random(10) . '.png';
                $destinationPath = public_path('/storage/user-signatures/');
                
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true, true);
                }

                Image::read($base64_image)
                    ->toPng()
                    ->save($destinationPath . '/' . $fileName);

                $validatedData['signature'] = '/storage/user-signatures/' . $fileName;
            } else {
                unset($validatedData['signature']);
            }
        }

        if (!empty($validatedData['password'])) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        } else {
            unset($validatedData['password']);
        }

        $user->update($validatedData);

        // Cek permission roles
        if ($request->has('roles')) {
            $user->syncRoles($validatedData['roles']);
        }

        // if (isset($validatedData['roles'])) {
        //     $user->syncRoles($validatedData['roles']);
        // }

        return new UserResource($user->load('roles'));
    }
    
    /**
     * Original
     * Update the specified resource in storage.
     */
    // public function update(UpdateUserRequest $request, User $user)
    // {
    //     $validatedData = $request->validated();

    //     if ($request->hasFile('profile_picture')) {
    //         if ($user->profile_picture) {
    //             Storage::disk('public')->delete($user->profile_pictures);
    //         }

    //         $file = $request->file('profile_picture');
    //         $fileName = 'profile-' . Str::random(10) . '.jpg';
    //         $path = 'user-profiles/' . $fileName;

    //         $processedImage = Image::read($file)
    //             ->scale(width: 500)
    //             ->toJpeg(quality: 75);

    //         Storage::disk('public')->put($path, (string) $processedImage);

    //         $validatedData['profile_picture'] = $path;
    //     }

    //     if ($request->filled('signature')) {
    //         if (Str::startsWith($request->input('signature'), 'data:image')) {
    //             if ($user->signature) {
    //                 Storage::disk('public')->delete($user->signature);
    //             }

    //             $base64_image = $request->input('signature');
    //             $fileName = 'signature-' . Str::random(10) . '.png';
    //             $path = 'user-signatures/' . $fileName;

    //             $processedImage = Image::read($base64_image)
    //                 ->toPng();

    //             Storage::disk('public')->put($path, (string) $processedImage);
    //             $validatedData['signature'] = $path;
    //         }
    //     }

    //     if (!empty($validatedData['password'])) {
    //         $validatedData['password'] = Hash::make($validatedData['password']);
    //     } else {
    //         unset($validatedData['password']);
    //     }
    //     $user->update($validatedData);
    //     if (isset($validatedData['roles'])) {
    //         $user->syncRoles($validatedData['roles']);
    //     }

    //     return new UserResource($user->load('roles'));
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        $user->delete();
        return response()->noContent();
    }
}
