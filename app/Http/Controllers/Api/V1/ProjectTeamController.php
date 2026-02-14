<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectTeamRequest;
use App\Http\Resources\ProjectTeamMemberResource;
use App\Http\Resources\UserResource;
use App\Models\Project;
use App\Models\ProjectTeamMember;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProjectTeamController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Project $project)
    {
        $this->authorize('view', $project);
        $teamMembers = $project->teamMembers()->with(['user', 'contact'])->get();
        return ProjectTeamMemberResource::collection($teamMembers);

        // v2
        // $teamMembers = $project->teamMembers()->with('user')->get();
        // return ProjectTeamMemberResource::collection($teamMembers);

        // Original v1
        // $teamWithRoles = $project->team()->with('roles')->get();
        // return UserResource::collection($teamWithRoles);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage. v3 08/09/25
     */
    // public function store(StoreProjectTeamRequest $request, Project $project)
    // {
    //     $this->authorize('update', $project);
    //     $validatedData = $request->validated();

    //     $pivotData = [
    //         'role_in_project' => $validatedData['role_in_project'],
    //     ];

    //     if (!empty($validatedData['user_id'])) {
    //         // Skenario 1: Menambahkan user yang terdaftar
    //         $project->teamMembers()->attach($validatedData['user_id'], $pivotData);
    //     } elseif (!empty($validatedData['contact_id'])) {
    //         // Skenario 2: Menambahkan anggota eksternal dari table contacts (insert manual)
    //         DB::table('project_user')->insert([
    //             'project_id' => $project->id,
    //             'user_id' => null,
    //             'contact_id' => $validatedData['contact_id'],
    //             'role_in_project' => $validatedData['role_in_project'],
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);
    //     }

    //     return response()->json(['message' => 'Anggota tim berhasil ditambahkan.']);
    // }

    /**
     * Store a newly created resource in storage. v4 08/09/25
     */
    public function store(StoreProjectTeamRequest $request, Project $project)
    {
        $this->authorize('update', $project);
        $validatedData = $request->validated();

        $validatedData['project_id'] = $project->id;

        $teamMember = ProjectTeamMember::create($validatedData);

        return (new ProjectTeamMemberResource($teamMember->load(['user', 'contact'])))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Store method v2
     */
    // public function store(StoreProjectTeamRequest $request)
    // {
    //     $validatedData = $request->validated();
    //     $project = Project::findOrFail($validatedData['project_id']);
    //     $this->authorize('update', $project);

    //     // Cek skenario mana yang dijalankan
    //     if (!empty($validatedData['user_id'])) {
    //         // Skenario 1: Menambahkan user yang terdaftar
    //         $project->team()->attach($validatedData['user_id'], ['role_in_project' => $validatedData['role_in_project']]);
    //     } else {
    //         // Skenario 2: Menambahkan anggota eksternal (manual)
    //         // Jika insert manual langsung ke pivot table tidak bisa menggunakan relasi team().
    //         DB::table('project_user')->insert([
    //             'project_id' => $project->id,
    //             'user_id' => null,
    //             'external_member_name' => $validatedData['external_member_name'],
    //             'role_in_project' => $validatedData['role_in_project'],
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);
    //     }

    //     return response()->json(['message' => 'Anggota tim berhasil ditambahkan.']);
    // }

    /**
     * Original store method v1
     */
    // public function store(StoreProjectTeamRequest $request, Project $project)
    // $this->authorize('update', $project);
    // $project->team()->attach($request->validated()['user_id']);
    // return response()->json(['message' => 'Anggota tim berhasil ditambahkan.']);
    // }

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

    // /**
    //  * Remove the specified resource from storage. v1
    //  */
    // public function destroy(Project $project, User $user)
    // {
    //     $this->authorize('update', $project);
    //     $project->team()->detach($user->id);
    //     return response()->noContent();
    // }

    /**
     * Remove the specified resource from storage. v2 11/09/2025
     */
    // public function destroy(Project $project, ProjectTeamMember $teamMember)
    // {
    //     dd($project->id, $teamMember->project_id, $teamMember->id); // gunakan id

    //     $this->authorize('update', $project);

    //     if ($teamMember->project_id !== $project->id) {
    //         abort(403, 'Anggota tim tidak termasuk ke proyek ini');
    //     }

    //     $teamMember->delete();

    //     return response()->noContent();
    // }

    /**
     * Remove the specified resource from storage. v2 11/09/2025
     */
    public function destroy(Project $project, ProjectTeamMember $projectTeamMember)
    {
        $this->authorize('update', $project);

        // Debug: log data untuk troubleshooting
        \Log::info('Deleting team member', [
            'team_member_id' => $projectTeamMember->id,
            'team_member_project_id' => $projectTeamMember->project_id,
            'target_project_id' => $project->id,
            'user_id' => auth()->id()
        ]);

        // Validasi: pastikan team member belong to project
        if ($projectTeamMember->project_id != $project->id) {
            \Log::error('Team member project mismatch', [
                'expected' => $project->id,
                'actual' => $projectTeamMember->project_id
            ]);
            abort(403, 'Anggota tim tidak termasuk ke proyek ini');
        }

        $projectTeamMember->delete();

        return response()->noContent();
    }
}
