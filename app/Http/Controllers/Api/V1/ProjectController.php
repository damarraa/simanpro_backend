<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\VehicleAssignmentResource;
use App\Models\Project;
use App\Services\FcmService;
use App\Notifications\NewProjectAssignedNotification;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    use AuthorizesRequests;
    protected $fcmService;

    public function __construct(FcmService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $query = Project::select('id', 'job_name', 'contract_num', 'status', 'start_date', 'project_manager_id', 'client_id')
            ->with([
                'projectManager:id,name',
                'client:id,client_name'
            ]);

        $query = Project::with(['projectManager', 'client', 'defaultWarehouse', 'job', 'teamMembers.user']);

        $query->when($request->boolean('assigned_to_me'), function ($q) use ($request) {
            return $q->assignedTo($request->user());
        });

        $projects = $query->latest()->paginate($perPage);

        return response()->json([
            'data' => ProjectResource::collection($projects),
            'meta' => [
                'current_page' => $projects->currentPage(),
                'from' => $projects->firstItem(),
                'last_page' => $projects->lastPage(),
                'per_page' => $projects->perPage(),
                'to' => $projects->lastItem(),
                'total' => $projects->total(),
            ],
            'links' => [
                'first' => $projects->url(1),
                'last' => $projects->url($projects->lastPage()),
                'prev' => $projects->previousPageUrl(),
                'next' => $projects->nextPageUrl(),
            ]
        ]);
    }

    // public function index(Request $request)
    // {
    //     $query = Project::with(['projectManager', 'client', 'defaultWarehouse', 'job', 'teamMembers.user']);

    //     $query->when($request->boolean('assigned_to_me'), function ($q) use ($request) {
    //         return $q->assignedTo($request->user());
    //     });

    //     $projects = $query->latest()->paginate(10);

    //     return ProjectResource::collection($projects);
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
    public function store(StoreProjectRequest $request)
    {
        $validatedData = $request->validated();
        $teamMembersData = Arr::pull($validatedData, 'team_members', []);

        try {
            $project = DB::transaction(function () use ($validatedData, $teamMembersData) {
                $project = Project::create($validatedData);

                if (!empty($teamMembersData)) {
                    $project->teamMembers()->createMany($teamMembersData);
                }
                $project->load(['client', 'projectManager', 'job', 'defaultWarehouse', 'teamMembers.user', 'teamMembers.contact']);

                return $project;
            });

            $projectManager = $project->projectManager;
            if ($projectManager) {

                try {
                    Notification::send($projectManager, new NewProjectAssignedNotification($project));
                } catch (\Exception $e) {
                    \Log::error("Web Notification Fail: " . $e->getMessage());
                }

                $clientName = $project->client->name ?? 'Unknown Client';

                $notificationPayload = [
                    'title' => 'Project Baru Ditugaskan! 🏗️',
                    'body' => "Project: {$project->job_name} | Client: {$clientName}",
                ];

                $dataPayload = [
                    'type' => 'project_assignment',
                    'id' => (string) $project->id,
                    'action' => 'view_detail'
                ];

                $tokens = $projectManager->fcmTokens->pluck('token')->toArray();

                if (!empty($tokens)) {
                    foreach ($tokens as $token) {
                        try {
                            $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                        } catch (\Exception $e) {
                            \Log::warning("FCM Project Fail to {$projectManager->name}: " . $e->getMessage());
                        }
                    }
                }
            }

            return (new ProjectResource($project))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to create project',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return new ProjectResource($project->load(['client', 'projectManager', 'job', 'defaultWarehouse', 'teamMembers.user', 'teamMembers.contact', 'assignedVehicles']));
    }

    /**
     * Menampilkan semua penugasan
     * kendaraan dan alat berat untuk proyek.
     */
    public function vehicleAssignments(Project $project)
    {
        $this->authorize('view', $project);

        $assignments = $project->vehicleAssignments()->with(['vehicle', 'driver'])->get();
        return VehicleAssignmentResource::collection($assignments);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage. v2 11/09/2025
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        $validatedData = $request->validated();
        $teamMembersData = Arr::pull($validatedData, 'team_members', []);

        $project->update($validatedData);

        if (!empty($teamMembersData)) {
            // kalau mau replace semua anggota tim lama:
            $project->teamMembers()->delete();
            $project->teamMembers()->createMany($teamMembersData);

            // atau kalau mau sync pakai id:
            // $project->teamMembers()->upsert($teamMembersData, ['id'], ['role_in_project', 'user_id', 'contact_id']);
        }

        return new ProjectResource($project->load([
            'client',
            'projectManager',
            'job',
            'defaultWarehouse',
            'teamMembers.user',
            'teamMembers.contact'
        ]));
    }

    /**
     * Update the specified resource in storage. v1
     */
    // public function update(UpdateProjectRequest $request, Project $project)
    // {
    //     $project->update($request->validated());

    //     return new ProjectResource($project->load(['client', 'projectManager', 'job', 'defaultWarehouse']));
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return response()->noContent();
    }
}
