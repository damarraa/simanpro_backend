<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class WorkActivityLogResource extends JsonResource
{
    public function toArray(Request $request): array
{
    // Force load relationships jika belum diload
    if ($this->resource->relationLoaded('workItem')) {
        $workItem = $this->workItem;
    } else {
        $workItem = $this->workItem()->with('template.parent.parent')->first();
    }
    
    $workName = $workItem->work_name ?? 'DEFAULT WORK NAME';
    $subWorkName = $workItem->sub_work_name ?? 'DEFAULT SUB WORK';
    $unit = $workItem->unit ?? 'Sat';
    $volume = $workItem->volume ?? 0;

    \Log::info("WorkActivityLogResource Data:", [
        'activity_id' => $this->id,
        'work_name' => $workName,
        'sub_work_name' => $subWorkName,
        'unit' => $unit,
        'volume' => $volume,
        'has_workItem' => !is_null($workItem),
        'workItem_loaded' => $this->resource->relationLoaded('workItem')
    ]);

    return [
        'id' => $this->id,
        'realization_date' => $this->realization_date,
        'realized_volume' => (float) $this->realized_volume,
        'notes' => $this->notes,
        'realization_docs_urls' => collect($this->realization_docs_path)->map(function ($path) {
            return $path ? Storage::url($path) : null;
        })->filter(),
        'control_docs_urls' => collect($this->control_docs_path)->map(function ($path) {
            return $path ? Storage::url($path) : null;
        })->filter(),

        // Data langsung, bukan melalui whenLoaded
        'work_name' => $workName,
        'sub_work_name' => $subWorkName,
        
        'work_item' => [
            'id' => $workItem->id ?? null,
            'name' => $workName,
            'sub_work' => $subWorkName,
            'planned_volume' => $volume,
            'unit' => $unit,
            'total_realized' => $workItem->total_realized ?? 0,
            'remaining_volume' => $workItem->remaining_volume ?? 0,
        ],

        'creator' => [
            'id' => optional($this->creator)->id,
            'name' => optional($this->creator)->name,
        ],
    ];
}
    
    /**
     * Updated version 1.0.2 - 24/09/25
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // public function toArray(Request $request): array
    // {
    //     return [
    //         'id' => $this->id,
    //         'realization_date' => $this->realization_date,
    //         'realized_volume' => (float) $this->realized_volume,
    //         'notes' => $this->notes,
    //         // 'realization_docs_urls' => collect($this->realization_docs_path)->map(function ($path) {
    //         //     return Storage::url($path);
    //         // }),
    //         'realization_docs_urls' => collect($this->realization_docs_path)->map(function ($path) {
    //             return $path ? Storage::url($path) : null;
    //         })->filter(),
    //         // 'control_docs_urls' => collect($this->control_docs_path)->map(function ($path) {
    //         //     return Storage::url($path);
    //         // }),
    //         'control_docs_urls' => collect($this->control_docs_path)->map(function ($path) {
    //             return $path ? Storage::url($path) : null;
    //         })->filter(),

    //         'work_name' => $this->whenLoaded('workItem', fn() => $this->workItem->work_name),
    //         'sub_work_name' => $this->whenLoaded('workItem', fn() => $this->workItem->sub_work_name),

    //         'work_item' => $this->whenLoaded('workItem', fn() => [
    //             'id' => $this->workItem->id,
    //             'name' => $this->workItem->work_name,
    //             'sub_work' => $this->workItem->sub_work_name,
    //             'planned_volume' => $this->workItem->volume,
    //             'unit' => $this->workItem->unit ?: 'Sat',
    //             'total_realized' => $this->workItem->total_realized,
    //             'remaining_volume' => $this->workItem->remaining_volume,
    //         ]),

    //         'creator' => [
    //             'id' => optional($this->creator)->id,
    //             'name' => optional($this->creator)->name,
    //         ],
    //     ];
    // }

    /**
     * Original version
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // public function toArray(Request $request): array
    // {
    //     $workItemName = $this->workItem->subWork->name ?? $this->workItem->work->name;
    //     return [
    //         'id' => $this->id,
    //         'realized_volume' => (float) $this->realized_volume,
    //         'notes' => $this->notes,
    //         'realization_docs_url' => $this->realization_docs_path ? Storage::url($this->realization_docs_path) : null,
    //         'control_docs_url' => $this->control_docs_path ? Storage::url($this->control_docs_path) : null,
    //         'work_item' => $this->whenLoaded('workItem', fn() => [
    //             'id' => $this->workItem->id,
    //             // 'name' => $this->workItem->name,
    //             'name' => $workItemName,
    //             'unit' => $this->workItem->unit,
    //         ]),
    //     ];
    // }
}
