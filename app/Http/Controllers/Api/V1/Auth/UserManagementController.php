<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $sortBy = $request->input('sort_by', 'role_custom');
        $sortDirection = $request->input('sort_direction', 'asc');

        $selectColumns = [
            'users.id',
            'users.name',
            'users.email',
            'users.address',
            'users.phone',
            'users.profile_picture',
            'users.signature',
            'users.is_active',
            'users.last_active_at',
            'users.created_at',
            'users.employee_id',
            'users.job_title',
            'users.department_id',
            'users.office_id'
        ];

        $query = User::select($selectColumns)->with('roles:id,name', 'department', 'office');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        if ($sortBy === 'role_custom') {
            $query->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id');

            $roleOrder = ['Super Admin', 'Admin', 'Logistic', 'Project Manager', 'Supervisor', 'Staff', 'Driver'];
            $rolesString = "'" . implode("','", $roleOrder) . "'";

            $query->orderByRaw("FIELD(roles.name, $rolesString) $sortDirection");
            $query->groupBy($selectColumns);
        
        } elseif ($sortBy === 'employee_id') {
            if ($sortDirection === 'asc') {
                $query->orderByRaw('users.employee_id IS NULL ASC, users.employee_id ASC');
            } else {
                $query->orderBy('users.employee_id', 'desc');
            }
        } elseif ($sortBy === 'name') {
            $query->orderBy('users.name', $sortDirection);
        } elseif ($sortBy === 'email') {
            $query->orderBy('users.email', $sortDirection);
        } else {
            $query->latest('users.created_at');
        }

        $users = $query->paginate($perPage);

        return response()->json([
            'data' => UserResource::collection($users),
            'meta' => [
                'current_page' => $users->currentPage(),
                'from' => $users->firstItem(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'to' => $users->lastItem(),
                'total' => $users->total(),
            ],
            'links' => [
                'first' => $users->url(1),
                'last' => $users->url($users->lastPage()),
                'prev' => $users->previousPageUrl(),
                'next' => $users->nextPageUrl(),
            ]
        ]);
    }

    // public function index(Request $request)
    // {
    //     $query = User::with('roles');
    //     if ($request->has('search')) {
    //         $search = $request->search;
    //         $query->where(function ($q) use ($search) {
    //             $q->where('name', 'like', "%{$search}%")
    //                 ->orWhere('email', 'like', "%{$search}%");
    //         });
    //     }

    //     $users = $query->latest()->paginate(10);
    //     return UserResource::collection($users);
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
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|exists:roles,name',
            'is_active' => 'boolean',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'employee_id' => 'nullable|string|unique:users,employee_id',
            'job_title' => 'nullable|string|max:100',
            'join_date' => 'nullable|date',
            'birth_date' => 'nullable|date',
            'base_salary' => 'nullable|numeric|min:0',
            'office_id' => 'nullable|exists:office_locations,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_active' => true,
                'phone' => $request->phone ?? null,
                'address' => $request->address ?? null,
                'employee_id' => $request->employee_id ?? null,
                'job_title' => $request->job_title ?? null,
                'join_date' => $request->join_date ?? null,
                'birth_date' => $request->birth_date ?? null,
                'base_salary' => $request->base_salary ?? 0,
                'office_id' => $request->office_id ?? null,
                'department_id' => $request->department_id ?? null,
            ]);

            $user->assignRole($request->role);
        });

        return response()->json(['message' => 'User created successfully'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with('roles', 'department', 'office')->findOrFail($id);
        return new UserResource($user);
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
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|exists:roles,name',
            'password' => 'nullable|min:8',
            'is_active' => 'boolean',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'employee_id' => 'nullable|string|unique:users,employee_id,' . $user->id,
            'job_title' => 'nullable|string|max:100',
            'join_date' => 'nullable|date',
            'birth_date' => 'nullable|date',
            'base_salary' => 'nullable|numeric|min:0',
            'office_id' => 'nullable|exists:office_locations,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        DB::transaction(function () use ($request, $user) {
            $dataToUpdate = [
                'name' => $request->name,
                'email' => $request->email,
                'is_active' => $request->boolean('is_active'),
                'phone' => $request->phone ?? null,
                'address' => $request->address ?? null,
                'employee_id' => $request->employee_id ?? null,
                'job_title' => $request->job_title ?? null,
                'join_date' => $request->join_date ?? null,
                'birth_date' => $request->birth_date ?? null,
                'base_salary' => $request->base_salary ?? 0,
                'office_id' => $request->office_id ?? null,
                'department_id' => $request->department_id ?? null,
            ];

            if ($request->filled('password')) {
                $dataToUpdate['password'] = Hash::make($request->password);
            }

            $user->update($dataToUpdate);
            $user->syncRoles($request->role);
        });

        return response()->json(['message' => 'User updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        
        if (auth()->id() == $user->id) {
            return response()->json(['message' => 'Cannot delete your own account'], 403);
        }
        $user->update(['is_active' => false]);

        return response()->json(['message' => 'User deactivated successfully']);
    }
}
