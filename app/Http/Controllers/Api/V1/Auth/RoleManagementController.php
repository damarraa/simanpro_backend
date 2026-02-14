<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use Spatie\Permission\Models\Role;
use App\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class RoleManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $sortBy = $request->input('sort_by', 'hierarchy');
        $sortDirection = $request->input('sort_direction', 'asc');

        $query = Role::withCount('users');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($sortBy === 'hierarchy') {        
            $roleOrder = [
                'Super Admin',
                'Admin',
                'Logistic',
                'Project Manager',
                'Supervisor',
            ];

            $rolesString = "'" . implode("','", $roleOrder) . "'";
            $query->orderByRaw("FIELD(name, $rolesString) $sortDirection");
            $query->orderBy('name', 'asc');
        } elseif ($sortBy === 'users_count') {
            $query->orderBy('users_count', $sortDirection);
        } else {
            $query->orderBy('name', $sortDirection);
        }

        $roles = $query->paginate($perPage);

        return response()->json([
            'data' => $roles->items(),
            'meta' => [
                'current_page' => $roles->currentPage(),
                'from' => $roles->firstItem(),
                'last_page' => $roles->lastPage(),
                'per_page' => $roles->perPage(),
                'to' => $roles->lastItem(),
                'total' => $roles->total(),
            ],
            'links' => [
                'first' => $roles->url(1),
                'last' => $roles->url($roles->lastPage()),
                'prev' => $roles->previousPageUrl(),
                'next' => $roles->nextPageUrl(),
            ]
        ]);
    }

    // public function index()
    // {
    //     $roles = Role::withCount('users')
    //             ->orderBy('name', 'asc')
    //             ->get();

    //     return response()->json($roles);
    // }
    
    /**
     * Get permission list.
     */
    public function getPermissions()
    {
        $permissions = Permission::all();
        return response()->json($permissions);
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
           'name' => 'required|unique:roles,name',
           'permissions' => 'array'
        ]);
        
        DB::transaction(function () use ($request) {
            $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
            if (!empty($request->permissions)) {
                $role->syncPermissions($request->permissions);
            }
        });
        
        return response()->json(['message' => 'Role created successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $role = Role::findOrFail($id);
        $role = Role::with('permissions')->findOrFail($id);
        return response()->json($role);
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
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'array'
        ]);

        DB::transaction(function () use ($request, $role) {
            $role->update(['name' => $request->name]);
            $role->syncPermissions($request->permissions);
        });

        return response()->json(['message' => 'Role updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        if ($role->name === 'Super Admin' || $role->users()->exists()) {
            return response()->json(['message' => 'Cannot delete this role'], 403);
        }

        $role->delete();
        return response()->json(['message' => 'Role deleted successfully']);
    }
}
