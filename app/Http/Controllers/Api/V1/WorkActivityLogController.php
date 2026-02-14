<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkActivityLogRequest;
use App\Http\Requests\UpdateWorkActivityLogRequest;
use App\Http\Resources\WorkActivityLogResource;
use App\Models\DailyProjectReport;
use App\Models\ProjectWorkItem;
use App\Models\WorkActivityLog;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WorkActivityLogController extends Controller
{
    use AuthorizesRequests;

    /**
     * Eager loading relationships untuk konsistensi
     */
    private const INCLUDED_RELATIONS = [
        'workItem.subWork.work',
        'workItem.workItemMaterials',
        'workItem.workItemLabors',
        'workItem.template.parent.parent',
        'creator'
    ];
    
    public function index(DailyProjectReport $dailyReport)
    {
        $logs = $dailyReport->workActivities()->with(['workItem.work', 'workItem.subWork', 'workItem.template.parent.parent', 'creator'])->get();
        return WorkActivityLogResource::collection($logs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWorkActivityLogRequest $request, DailyProjectReport $dailyReport): JsonResponse
    {
        try {
            // Authorization check
            $this->authorize('create', [WorkActivityLog::class, $dailyReport]);

            return DB::transaction(function () use ($request, $dailyReport) {
                $validatedData = $request->validated();
                $validatedData['created_by'] = auth()->id();

                // Volume validation
                $volumeValidation = $this->validateVolume($validatedData['work_item_id'], $validatedData['realized_volume']);
                // Process file uploads
                $fileData = $this->processFileUploads($request, $dailyReport->project_id);
                
                // Merge file paths dengan validated data
                $activityData = array_merge($validatedData, $fileData);

                // Create activity log
                $activityLog = $dailyReport->workActivities()->create($activityData);
                $activityLog->load(self::INCLUDED_RELATIONS);

                Log::info('Work activity log created successfully', [
                    'activity_log_id' => $activityLog->id,
                    'daily_report_id' => $dailyReport->id,
                    'work_item_id' => $validatedData['work_item_id']
                ]);

                return (new WorkActivityLogResource($activityLog))
                    ->response()
                    ->setStatusCode(Response::HTTP_CREATED);

            });
            
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'Unauthorized to create work activity log.'
            ], Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            Log::error('Failed to create work activity log', [
                'daily_report_id' => $dailyReport->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'message' => 'Failed to create work activity log.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkActivityLog $activityLog): JsonResponse
    {
        try {
            $this->authorize('view', $activityLog);

            $activityLog->load(self::INCLUDED_RELATIONS);

            return response()->json([
                'data' => new WorkActivityLogResource($activityLog)
            ]);
            
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'Unauthorized to view this work activity log.'
            ], Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            Log::error('Failed to fetch work activity log', [
                'activity_log_id' => $activityLog->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Failed to retrieve work activity log.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWorkActivityLogRequest $request, WorkActivityLog $activityLog): JsonResponse
    {
        try {
            $this->authorize('update', $activityLog);

            return DB::transaction(function () use ($request, $activityLog) {
                $validatedData = $request->validated();

                // Volume validation jika realized_volume diupdate
                // if (isset($validatedData['realized_volume'])) {
                //     $volumeValidation = $this->validateVolume(
                //         $activityLog->work_item_id, 
                //         $validatedData['realized_volume'],
                //         $activityLog->id
                //     );
                    
                //     if (!$volumeValidation['valid']) {
                //         return response()->json([
                //             'message' => $volumeValidation['message'],
                //             'remaining_volume' => $volumeValidation['remaining_volume']
                //         ], Response::HTTP_UNPROCESSABLE_ENTITY);
                //     }
                // }

                // Process file updates
                $fileData = $this->processFileUpdates($request, $activityLog);

                // Merge data untuk update
                $updateData = array_merge($validatedData, $fileData);

                // Update activity log
                $activityLog->update($updateData);
                $activityLog->load(self::INCLUDED_RELATIONS);

                Log::info('Work activity log updated successfully', [
                    'activity_log_id' => $activityLog->id
                ]);

                return response()->json([
                    'data' => new WorkActivityLogResource($activityLog)
                ]);

            });
            
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'Unauthorized to update this work activity log.'
            ], Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            Log::error('Failed to update work activity log', [
                'activity_log_id' => $activityLog->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Failed to update work activity log.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkActivityLog $activityLog): JsonResponse
    {
        try {
            $this->authorize('delete', $activityLog);

            DB::transaction(function () use ($activityLog) {
                // Delete associated files
                $this->deleteActivityFiles($activityLog);
                
                // Delete the record
                $activityLog->delete();
            });

            Log::info('Work activity log deleted successfully', [
                'activity_log_id' => $activityLog->id
            ]);

            return response()->json([
                'message' => 'Berhasil menghapus log aktivitas pekerjaan.'
            ], 200);
            
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'Unauthorized to delete this work activity log.'
            ], Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            Log::error('Failed to delete work activity log', [
                'activity_log_id' => $activityLog->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Failed to delete work activity log.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Validate volume against remaining volume
     */
    private function validateVolume(int $workItemId, float $realizedVolume, ?int $excludeActivityLogId = null): array
    {
        $workItem = ProjectWorkItem::findOrFail($workItemId);
        
        $query = $workItem->activityLogs();
        if ($excludeActivityLogId) {
            $query->where('id', '!=', $excludeActivityLogId);
        }
        
        $totalRealized = $query->sum('realized_volume');
        $remaining = $workItem->volume - $totalRealized;

        if ($realizedVolume > $remaining) {
            return [
                'valid' => false,
                'message' => 'Volume realisasi melebihi sisa volume yang tersedia',
                'remaining_volume' => $remaining
            ];
        }

        return [
            'valid' => true,
            'remaining_volume' => $remaining
        ];
    }

    /**
     * Process file uploads for new activity log
     */
    private function processFileUploads(Request $request, int $projectId): array
    {
        $fileData = [];
        $dateString = now()->format('Ymd');
        $contractNumber = $request->attributes->get('contract_number', 'NO-CONTRACT');
        $safeContractNumber = str_replace(['/', '\\', ' '], '-', $contractNumber);
        $baseFilenamePrefix = "{$dateString}-{$projectId}-{$safeContractNumber}";

        // Process realization docs
        if ($request->hasFile('realization_docs')) {
            $fileData['realization_docs_path'] = $this->processImageUploads(
                $request->file('realization_docs'),
                $projectId,
                'realization',
                $baseFilenamePrefix
            );
        }

        // Process control docs
        if ($request->hasFile('control_docs')) {
            $fileData['control_docs_path'] = $this->processImageUploads(
                $request->file('control_docs'),
                $projectId,
                'control',
                $baseFilenamePrefix
            );
        }

        return $fileData;
    }

    /**
     * Process file updates for existing activity log
     */
    private function processFileUpdates(Request $request, WorkActivityLog $activityLog): array
    {
        $fileData = [];
        $projectId = $activityLog->dailyReport->project_id;

        // Process realization docs updates
        $realizationPaths = $activityLog->realization_docs_path ?? [];
        if ($request->filled('deleted_realization_docs')) {
            $realizationPaths = $this->deleteFiles($request->input('deleted_realization_docs'), $realizationPaths);
        }
        if ($request->hasFile('realization_docs')) {
            $newPaths = $this->processImageUploads(
                $request->file('realization_docs'),
                $projectId,
                'realization',
                $this->generateFilenamePrefix($projectId)
            );
            $realizationPaths = array_merge($realizationPaths, $newPaths);
        }
        $fileData['realization_docs_path'] = array_values($realizationPaths);

        // Process control docs updates
        $controlPaths = $activityLog->control_docs_path ?? [];
        if ($request->filled('deleted_control_docs')) {
            $controlPaths = $this->deleteFiles($request->input('deleted_control_docs'), $controlPaths);
        }
        if ($request->hasFile('control_docs')) {
            $newPaths = $this->processImageUploads(
                $request->file('control_docs'),
                $projectId,
                'control',
                $this->generateFilenamePrefix($projectId)
            );
            $controlPaths = array_merge($controlPaths, $newPaths);
        }
        $fileData['control_docs_path'] = array_values($controlPaths);

        return $fileData;
    }

    /**
     * Delete files from storage and return updated paths array
     */
    private function deleteFiles(array $urlsToDelete, array $currentPaths): array
    {
        $pathsToDelete = collect($urlsToDelete)->map(function ($url) {
            if (str_starts_with($url, config('app.url') . '/storage/')) {
                return str_replace(config('app.url') . '/storage/', '', $url);
            }
            if (str_starts_with($url, '/storage/')) {
                return substr($url, strlen('/storage/'));
            }
            return ltrim($url, '/');
        })->all();

        // Delete from storage
        Storage::disk('public')->delete($pathsToDelete);

        // Remove from current paths
        return array_diff($currentPaths, $pathsToDelete);
    }

    /**
     * Delete all files associated with activity log
     */
    private function deleteActivityFiles(WorkActivityLog $activityLog): void
    {
        $filesToDelete = [];

        if (!empty($activityLog->realization_docs_path)) {
            $filesToDelete = array_merge($filesToDelete, $activityLog->realization_docs_path);
        }

        if (!empty($activityLog->control_docs_path)) {
            $filesToDelete = array_merge($filesToDelete, $activityLog->control_docs_path);
        }

        if (!empty($filesToDelete)) {
            Storage::disk('public')->delete($filesToDelete);
        }
    }

    /**
     * Generate filename prefix for uploaded files
     */
    private function generateFilenamePrefix(int $projectId): string
    {
        $dateString = now()->format('Ymd');
        return "{$dateString}-{$projectId}-" . Str::random(8);
    }

    /**
     * Process image uploads dengan resizing (sama seperti yang Anda miliki)
     */
    private function processImageUploads(array $files, $projectId, string $docType, string $baseFilenamePrefix): array
    {
        // ... (implementasi processImageUploads yang sudah ada)
        // Tetap gunakan kode Anda yang sudah berfungsi
        $picturePaths = [];
        $destinationFolder = public_path("storage/activity-logs/{$projectId}/{$docType}");

        if (!File::exists($destinationFolder)) {
            File::makeDirectory($destinationFolder, 0775, true, true);
        }

        foreach ($files as $index => $file) {
            $counter = $index + 1;
            $filename = "{$baseFilenamePrefix}-" . strtoupper($docType) . "-{$counter}.jpg";
            $destinationPath = "{$destinationFolder}/{$filename}";

            $imageType = strtolower($file->getClientOriginalExtension());
            $image = null;

            switch ($imageType) {
                case 'jpg':
                case 'jpeg':
                    $image = imagecreatefromjpeg($file->getRealPath());
                    break;
                case 'png':
                    $image = imagecreatefrompng($file->getRealPath());
                    break;
                case 'webp':
                    $image = imagecreatefromwebp($file->getRealPath());
                    break;
            }

            if ($image) {
                $width = imagesx($image);
                $height = imagesy($image);
                $newWidth = 1080;
                $newHeight = round(($newWidth / $width) * $height);

                $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                imagejpeg($resizedImage, $destinationPath, 75);
                imagedestroy($image);
                imagedestroy($resizedImage);

                $picturePaths[] = "activity-logs/{$projectId}/{$docType}/{$filename}";
            }
        }

        return $picturePaths;
    }
}
