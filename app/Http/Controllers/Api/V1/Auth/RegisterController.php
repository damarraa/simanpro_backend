<?php
namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|string|unique:users',
            'phone'     => 'required|string|max:20',
            'password'  => 'required|string|min:8|confirmed',
            'signature' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $validatedData = $validator->validated();
        $signaturePath = null;

        if ($request->filled('signature')) {
            $base64_image = $request->input('signature');

            if (Str::contains($base64_image, 'base64')) {
                $fileName        = 'signature-' . Str::random(20) . '.png';
                $destinationPath = public_path('/storage/user-signatures/');

                if (! File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true, true);
                }

                try {
                    Image::read($base64_image)
                        ->toPng()
                        ->save($destinationPath . '/' . $fileName);

                    $signaturePath = '/storage/user-signatures/' . $fileName;
                } catch (\Exception $e) {
                    \Log::error("Gagal save signature: " . $e->getMessage());
                }
            }
        }

        $user = User::create([
            'name'     => $validatedData['name'],
            'email'    => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'password' => Hash::make($validatedData['password']),
            'signature' => $signaturePath
        ]);

        return response()->json([
            'message' => 'Pengguna berhasil didaftarkan',
            'user'    => $user], 201);
    }
}
