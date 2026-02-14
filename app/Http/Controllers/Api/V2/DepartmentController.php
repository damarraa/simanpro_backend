<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Department::query()->withCount('users');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('code', 'like', '%' . $request->search . '%');
        }

        if ($request->has('all')) {
            return response()->json(['data' => $query->orderBy('name')->get()]);
        }

        return response()->json($query->latest()->paginate(10));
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
    public function store(StoreDepartmentRequest $request)
    {
        $validatedData = $request->validated();

        $department = Department::create($validatedData);
        return response()->json([
            'message' => 'Departemen berhasil dibuat',
            'data' => $department
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $department = Department::with('users:id,name,job_title,profile_picture')
            ->withCount('users')
            ->findOrFail($id);

        return response()->json(['data' => $department]);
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
    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $validatedData = $request->validated();

        $department->update($validatedData);
        return response()->json([
            'message' => 'Data departemen berhasil diubah.',
            'data' => $department
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        if ($department->users()->count() > 0) {
            return response()->json([
                'message' => 'Tidak bisa menghapus departemen karena masih ada user terkait.'
            ], 400);
        }

        $department->delete();
        return response()->json([
            'message' => 'Departemen berhasil dihapus.'
        ]);
    }
}
