<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Http\Resources\ProjectTeamMemberResource;
use App\Http\Resources\DailyProjectReportResource;

class DailyReportExportResource extends JsonResource
{
    protected $reports;
    protected $filterDateFrom;
    protected $filterDateTo;

    public function __construct($project, $reports, $filterDateFrom, $filterDateTo)
    {
        parent::__construct($project);

        $this->reports = $reports;
        $this->filterDateFrom = $filterDateFrom;
        $this->filterDateTo = $filterDateTo;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $teamMembers = $this->whenLoaded('teamMembers');
        $formattedTeamMembers = ProjectTeamMemberResource::collection($teamMembers);
        $teamRoleSummary = $teamMembers->groupBy('role_in_project')
            ->map(fn($group) => $group->count());
        $teamRoleList = $teamRoleSummary->map(function ($count, $role) {
            return (object) ['role' => $role, 'count' => $count];
        })->values();

        return [
            'reports' => DailyProjectReportResource::collection($this->reports),
            'projectName' => $this->job_name ?? 'project',
            'tanggalCetak' => Carbon::now()->translatedFormat('d F Y'),
            'filterDateFrom' => $this->filterDateFrom,
            'filterDateTo' => $this->filterDateTo,
            'teamMembers' => $formattedTeamMembers,
            'teamRoleSummary' => $teamRoleSummary,
            'teamRoleList' => $teamRoleList,
        ];
    }
}
