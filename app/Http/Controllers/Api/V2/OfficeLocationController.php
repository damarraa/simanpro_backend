<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfficeLocationRequest;
use App\Http\Requests\UpdateOfficeLocationRequest;
use App\Models\OfficeLocation;
use Illuminate\Http\Request;

class OfficeLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = OfficeLocation::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', "%{$request->search}%")
                ->orWhere('address', 'like', "%{$request->search}%");
        }

        $query->orderBy('created_at', 'desc');

        return response()->json(
            $query->paginate($request->per_page ?? 10)
        );

        // return response()->json(['data' => OfficeLocation::all()]);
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
    public function store(StoreOfficeLocationRequest $request)
    {
        $validatedData = $request->validated();

        $office = OfficeLocation::create($validatedData);
        return response()->json([
            'message' => 'Lokasi kantor berhasil ditambahkan.',
            'data' => $office
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(OfficeLocation $officeLocation)
    {
        return response()->json(['data' => $officeLocation]);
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
    public function update(UpdateOfficeLocationRequest $request, OfficeLocation $officeLocation)
    {
        $validatedData = $request->validated();

        $officeLocation->update($validatedData);
        return response()->json([
            'message' => 'Lokasi kantor berhasil diperbarui.',
            'data' => $officeLocation
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OfficeLocation $officeLocation)
    {
        $officeLocation->delete();
        return response()->json([
            'message' => 'Lokasi kantor berhasil dihapus.'
        ]);
    }
}
