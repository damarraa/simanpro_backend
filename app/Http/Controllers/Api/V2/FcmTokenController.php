<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FcmTokenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $request->validate([
            'device_token' => 'required|string',
            'platform' => 'nullable|string|in:android,ios,web',
        ]);

        $user = Auth::user();
        $user->fcmTokens()->updateOrCreate(
            ['token' => $request->device_token],
            [
                'platform' => $request->platform ?? 'android',
                // 'device_id' => $request->device_id // Tambahkan jika kamu kirim device_id
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Token synchronized successfully'
        ]);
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
