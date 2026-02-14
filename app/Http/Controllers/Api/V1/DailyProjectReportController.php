<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDailyProjectReportRequest;
use App\Http\Requests\UpdateDailyProjectReportRequest;
use App\Http\Resources\DailyProjectReportResource;
use App\Http\Resources\DailyReportExportResource;
use App\Models\DailyProjectReport;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class DailyProjectReportController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Project $project)
    {
        $reports = $project->dailyReports()->with('submittedBy', 'workActivities.workItem.work', 'workActivities.workItem.subWork', 'workActivities.workItem.template.parent.parent')->latest('report_date')->get();
        return DailyProjectReportResource::collection($reports);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Update 20/10/2025.
     * Penambahan format nama gambar.
     */
    public function store(StoreDailyProjectReportRequest $request, Project $project)
    {
        // $this->authorize('addDailyReport', $project);

        $validatedData = $request->validated();
        $validatedData['submitted_by'] = auth()->id();
        
        $dateString = now()->format('Ymd');
        $projectId = $project->id;
        $contractNumber = $project->contract_num ?? 'NO-CONTRACT';
        $safeContractNumber = str_replace(['/', '\\', ' '], '-', $contractNumber);
        
        if ($request->filled('supervisor_signature')) {
            $base64_image = $request->input('supervisor_signature');

            if (Str::contains($base64_image, 'base64')) {
                $filename = "{$dateString}-{$projectId}-{$safeContractNumber}-supervisor-signature.png";
                $destinationFolder = public_path("/storage/daily-reports/{$project->id}/signatures");

                if (!File::exists($destinationFolder)) {
                    File::makeDirectory($destinationFolder, 0775, true, true);
                }

                Image::read($base64_image)
                    ->toPng()
                    ->save($destinationFolder . '/' . $filename);

                $validatedData['supervisor_signature'] = "daily-reports/{$project->id}/signatures/{$filename}";
            }
        }

        unset($validatedData['pictures']);

        $picturePaths = [];
        if ($request->hasFile('pictures')) {
            // $dateString = now()->format('Ymd');
            // $projectId = $project->id;
            // $contractNumber = $project->contract_num ?? 'NO-CONTRACT';
            // $safeContractNumber = str_replace(['/', '\\', ' '], '-', $contractNumber);

            foreach ($request->file('pictures') as $index => $file) {
                $counter = $index + 1;
                $filename = "{$dateString}-{$projectId}-{$safeContractNumber}-{$counter}.jpg";
                $destinationFolder = public_path("storage/daily-reports/{$project->id}");

                if (!File::exists($destinationFolder)) {
                    File::makeDirectory($destinationFolder, 0775, true, true);
                }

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

                    $picturePaths[] = "daily-reports/{$project->id}/{$filename}";
                }
            }
        }

        if (!empty($picturePaths)) {
            $validatedData['pictures'] = $picturePaths;
        }
        
        unset($validatedData['attachments']);
        
        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            $destinationFolder = public_path("storage/attachments/daily-reports/{$project->id}");

            if (! File::exists($destinationFolder)) {
                File::makeDirectory($destinationFolder, 0775, true, true);
            }

            // $folder = "attachments/daily-reports/{$project->id}";

            foreach ($request->file('attachments') as $index => $file) {
                $counter = $index + 1;
                $ext = $file->getClientOriginalExtension();
                $filename = "{$dateString}-{$projectId}-{$safeContractNumber}-attachment-{$counter}.{$ext}";
                $file->move($destinationFolder, $filename);
                // $path              = $file->storeAs($folder, 'public');
                $attachmentPaths[] = "attachments/daily-reports/{$project->id}/{$filename}";
            }
        }
        
        if (!empty($attachmentPaths)) {
            $validatedData['attachments'] = $attachmentPaths;
        }

        $dailyReport = $project->dailyReports()->create($validatedData);

        return (new DailyProjectReportResource($dailyReport))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Original
     * Store a newly created resource in storage.
     */
    // public function store(StoreDailyProjectReportRequest $request, Project $project)
    // {
    //     $this->authorize('addDailyReport', $project);

    //     $validatedData = $request->validated();
    //     $validatedData['submitted_by'] = auth()->id();

    //     unset($validatedData['pictures']);

    //     $picturePaths = [];
    //     if ($request->hasFile('pictures')) {
    //         foreach ($request->file('pictures') as $file) {
    //             $filename = Str::random(20) . '.jpg';
    //             $destinationFolder = public_path("storage/daily-reports/{$project->id}");

    //             if (!File::exists($destinationFolder)) {
    //                 File::makeDirectory($destinationFolder, 0775, true, true);
    //             }

    //             $destinationPath = "{$destinationFolder}/{$filename}";
    //             $imageType = strtolower($file->getClientOriginalExtension());
    //             $image = null;

    //             switch ($imageType) {
    //                 case 'jpg':
    //                 case 'jpeg':
    //                     $image = imagecreatefromjpeg($file->getRealPath());
    //                     break;
    //                 case 'png':
    //                     $image = imagecreatefrompng($file->getRealPath());
    //                     break;
    //                 case 'webp':
    //                     $image = imagecreatefromwebp($file->getRealPath());
    //                     break;
    //             }

    //             if ($image) {
    //                 $width = imagesx($image);
    //                 $height = imagesy($image);
    //                 $newWidth = 1080;
    //                 $newHeight = round(($newWidth / $width) * $height);

    //                 $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
    //                 imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    //                 imagejpeg($resizedImage, $destinationPath, 75);
    //                 imagedestroy($image);
    //                 imagedestroy($resizedImage);

    //                 $picturePaths[] = "daily-reports/{$project->id}/{$filename}";
    //             }
    //         }
    //     }

    //     if (!empty($picturePaths)) {
    //         $validatedData['pictures'] = $picturePaths;
    //     }

    //     // $validatedData['pictures'] = $picturePaths;
    //     $dailyReport = $project->dailyReports()->create($validatedData);

    //     // $dailyReport->load('pictures');
    //     return (new DailyProjectReportResource($dailyReport))
    //         ->response()
    //         ->setStatusCode(Response::HTTP_CREATED);
    // }

    /**
     * Display the specified resource.
     */
    public function show(DailyProjectReport $dailyReport)
    {
        return new DailyProjectReportResource($dailyReport->load(['project', 'submittedBy', 'workActivities.workItem.work', 'workActivities.workItem.subWork', 'workActivities.workItem.template.parent.parent']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Updated version 2: 18/11/25
     * Update the specified resource in storage.
     */
     public function update(UpdateDailyProjectReportRequest $request, DailyProjectReport $dailyReport)
    {
        $this->authorize('update', $dailyReport);
        $validatedData = $request->validated();
        
        if ($request->filled('supervisor_signature')) {
            if (Str::startsWith($request->input('supervisor_signature'), 'data:image')) {
                if ($dailyReport->supervisor_signature) {
                    $oldPath = public_path('storage/' . $dailyReport->supervisor_signature);
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }

                $base64_image = $request->input('supervisor_signature');
                $dateString = now()->format('Ymd');
                $filename = "{$dateString}-{$dailyReport->project_id}-rep-{$dailyReport->id}-supervisor-signature.png";
                // $filename = "{$dateString}-{$dailyReport->project_id}-supervisor-signature.png";
                $destinationFolder = public_path("storage/daily-reports/{$dailyReport->project_id}/signatures");

                if (!File::exists($destinationFolder)) {
                    File::makeDirectory($destinationFolder, 0775, true, true);
                }

                Image::read($base64_image)
                    ->toPng()
                    ->save($destinationFolder . '/' . $filename);

                $validatedData['supervisor_signature'] = "daily-reports/{$dailyReport->project_id}/signatures/{$filename}";
            } else {
                unset($validatedData['supervisor_signature']);
            }
        }

        $picturePaths    = $dailyReport->pictures ?? [];
        $attachmentPaths = $dailyReport->attachments ?? [];

        if ($request->filled('deleted_pictures')) {
            $urlsToDelete = $request->input('deleted_pictures', []);

            $pathsToDelete = collect($urlsToDelete)->map(function ($url) {
                // Normalisasi agar selalu jadi relative path
                // 1. Jika berupa full URL (https://.../storage/xxx) → ambil setelah '/storage/'
                if (str_starts_with($url, config('app.url') . '/storage/')) {
                    return str_replace(config('app.url') . '/storage/', '', $url);
                }

                // 2. Jika berupa '/storage/xxx' → ambil setelah 'storage/'
                if (str_starts_with($url, '/storage/')) {
                    return substr($url, strlen('/storage/'));
                }

                // 3. Jika sudah relatif (daily-reports/xxx) → pakai langsung
                return ltrim($url, '/');
            })->all();

            Storage::disk('public')->delete($pathsToDelete);
            $picturePaths = array_diff($picturePaths, $pathsToDelete);
        }

        if ($request->filled('deleted_attachments')) {
            $urlsToDelete = $request->input('deleted_attachments', []);

            $pathsToDelete = collect($urlsToDelete)->map(function ($url) {
                if (str_starts_with($url, config('app.url') . '/storage/')) {
                    return str_replace(config('app.url') . '/storage/', '', $url);
                }
                if (str_starts_with($url, '/storage/')) {
                    return substr($url, strlen('/storage/'));
                }
                return ltrim($url, '/');
            })->all();

            Storage::disk('public')->delete($pathsToDelete);
            $attachmentPaths = array_diff($attachmentPaths, $pathsToDelete);
        }

        if ($request->hasFile('pictures')) {
            foreach ($request->file('pictures') as $file) {
                $filename          = Str::random(20) . '.jpg';
                $destinationFolder = public_path("storage/daily-reports/{$dailyReport->project_id}");

                if (! File::exists($destinationFolder)) {
                    File::makeDirectory($destinationFolder, 0775, true, true);
                }
                $destinationPath = "{$destinationFolder}/{$filename}";
                $imageType       = strtolower($file->getClientOriginalExtension());
                $image           = null;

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
                    $width        = imagesx($image);
                    $height       = imagesy($image);
                    $newWidth     = 1080;
                    $newHeight    = round(($newWidth / $width) * $height);
                    $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
                    imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagejpeg($resizedImage, $destinationPath, 75);
                    imagedestroy($image);
                    imagedestroy($resizedImage);

                    $picturePaths[] = "daily-reports/{$dailyReport->project_id}/{$filename}";
                }
            }
        }

        if ($request->hasFile('attachments')) {
            $folder = "attachments/daily-reports/{$dailyReport->project_id}";

            foreach ($request->file('attachments') as $file) {
                $path              = $file->store($folder, 'public');
                $attachmentPaths[] = $path;
            }
        }

        unset(
            $validatedData['pictures'],
            $validatedData['deleted_pictures'],
            $validatedData['attachments'],
            $validatedData['deleted_attachments']
        );

        $dataToUpdate = array_merge($validatedData, [
            // Re-index array untuk memastikan format JSON benar (['a', 'b'] bukan {0: 'a', 2: 'b'})
            'pictures'    => array_values($picturePaths),
            'attachments' => array_values($attachmentPaths),
        ]);

        $dailyReport->update($dataToUpdate);
        $dailyReport->load(['submittedBy', 'project', 'workActivities']);
        return new DailyProjectReportResource($dailyReport);
    }
    
    /**
     * Updated version 22/09/25
     * Update the specified resource in storage.
     */
    // public function update(UpdateDailyProjectReportRequest $request, DailyProjectReport $dailyReport)
    // {
    //     $this->authorize('update', $dailyReport);
    //     $validatedData = $request->validated();

    //     $picturePaths = $dailyReport->pictures ?? [];

    //     if ($request->filled('deleted_pictures')) {
    //         $urlsToDelete = $request->input('deleted_pictures', []);

    //         $pathsToDelete = collect($urlsToDelete)->map(function ($url) {
    //             // Normalisasi agar selalu jadi relative path
    //             // 1. Jika berupa full URL (https://.../storage/xxx) → ambil setelah '/storage/'
    //             if (str_starts_with($url, config('app.url') . '/storage/')) {
    //                 return str_replace(config('app.url') . '/storage/', '', $url);
    //             }

    //             // 2. Jika berupa '/storage/xxx' → ambil setelah 'storage/'
    //             if (str_starts_with($url, '/storage/')) {
    //                 return substr($url, strlen('/storage/'));
    //             }

    //             // 3. Jika sudah relatif (daily-reports/xxx) → pakai langsung
    //             return ltrim($url, '/');
    //         })->all();

    //         // Original
    //         // $pathsToDelete = collect($urlsToDelete)->map(function ($url) {
    //         //     return str_replace(config('app.url') . '/storage/', '', $url);
    //         // })->all();

    //         Storage::disk('public')->delete($pathsToDelete);

    //         $picturePaths = array_diff($picturePaths, $pathsToDelete);
    //     }

    //     if ($request->hasFile('pictures')) {
    //         foreach ($request->file('pictures') as $file) {
    //             $filename = Str::random(20) . '.jpg';
    //             $destinationFolder = public_path("storage/daily-reports/{$dailyReport->project_id}");

    //             if (!File::exists($destinationFolder)) {
    //                 File::makeDirectory($destinationFolder, 0775, true, true);
    //             }
    //             $destinationPath = "{$destinationFolder}/{$filename}";
    //             $imageType = strtolower($file->getClientOriginalExtension());
    //             $image = null;

    //             switch ($imageType) {
    //                 case 'jpg':
    //                 case 'jpeg':
    //                     $image = imagecreatefromjpeg($file->getRealPath());
    //                     break;
    //                 case 'png':
    //                     $image = imagecreatefrompng($file->getRealPath());
    //                     break;
    //                 case 'webp':
    //                     $image = imagecreatefromwebp($file->getRealPath());
    //                     break;
    //             }

    //             if ($image) {
    //                 $width = imagesx($image);
    //                 $height = imagesy($image);
    //                 $newWidth = 1080;
    //                 $newHeight = round(($newWidth / $width) * $height);
    //                 $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
    //                 imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    //                 imagejpeg($resizedImage, $destinationPath, 75);
    //                 imagedestroy($image);
    //                 imagedestroy($resizedImage);

    //                 $picturePaths[] = "daily-reports/{$dailyReport->project_id}/{$filename}";
    //             }
    //         }
    //     }

    //     unset($validatedData['pictures'], $validatedData['deleted_pictures']);

    //     $dataToUpdate = array_merge($validatedData, [
    //         // Re-index array untuk memastikan format JSON benar (['a', 'b'] bukan {0: 'a', 2: 'b'})
    //         'pictures' => array_values($picturePaths)
    //     ]);

    //     $dailyReport->update($dataToUpdate);
    //     $dailyReport->load(['submittedBy', 'project', 'workActivities']);
    //     return new DailyProjectReportResource($dailyReport);
    // }

    /**
     * Original version
     * Update the specified resource in storage.
     */
    // public function update(UpdateDailyProjectReportRequest $request, DailyProjectReport $dailyReport)
    // {
    //     $this->authorize('update', $dailyReport);
    //     $dailyReport->update($request->validated());
    //     return new DailyProjectReportResource($dailyReport);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DailyProjectReport $dailyReport)
    {
        $this->authorize('delete', $dailyReport);
        $dailyReport->delete();
        return response()->noContent();
    }
    
    /**
     * Handle export request (PDF) for daily reports.
     */
    public function export(Request $request, Project $project)
    {
        $validated = $request->validate([
            'type' => 'required|in:excel,pdf',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d|after_or_equal:date_from',
            'ids' => 'nullable|array',
            'ids.*' => 'integer|exists:daily_project_reports,id',
            'report_format' => 'nullable|string',
        ]);

        $type = $validated['type'];
        $reportFormat = $validated['report_format'] ?? 'daily_log';
        Carbon::setLocale('id');

        if ($reportFormat === 'weekly_recap' && $type === 'pdf') {

            $startDate = $validated['date_from'];
            $endDate = $validated['date_to'];

            // Gunakan contract_value project untuk pembagi bobot
            $projectTotalValue = $project->contract_value > 0
                ? $project->contract_value
                : $project->workItems()->sum('contract_value');

            $rawItems = $project->workItems()
                // Load relasi template untuk mendapatkan Nama Kategori (work_name) & Sub Item
                ->with(['template.parent.parent'])

                // Hitung Volume Minggu Lalu ( < Start Date )
                ->withSum(['activityLogs as last_week_vol' => function ($q) use ($startDate) {
                    $q->whereHas('dailyReport', function ($dr) use ($startDate) {
                        $dr->where('report_date', '<', $startDate);
                    });
                }], 'realized_volume')

                // Hitung Volume Minggu Ini ( Start <= Date <= End )
                ->withSum(['activityLogs as current_week_vol' => function ($q) use ($startDate, $endDate) {
                    $q->whereHas('dailyReport', function ($dr) use ($startDate, $endDate) {
                        $dr->whereBetween('report_date', [$startDate, $endDate]);
                    });
                }], 'realized_volume')
                ->get();

            // Group by 'work_name' (Nama Kategori) yang didapat dari Accessor model
            $grouped = $rawItems->groupBy('work_name');
            
            // Inisialisasi counter untuk huruf A (ASCII 65)
            $categoryCounter = 0;

            $formattedCategories = $grouped->map(function ($items, $categoryName) use ($projectTotalValue, &$categoryCounter) {
                
                $categoryCode = chr(65 + $categoryCounter);
                $categoryCounter++;

                $formattedItems = $items->map(function ($item) use ($projectTotalValue) {
                    // Data kontrak
                    $volContract = (float) $item->volume;
                    $valContract = (float) $item->contract_value;

                    // Hitung Bobot Item (%) terhadap Total Proyek
                    // Rumus: (Nilai Rupiah Item / Total Rupiah Proyek) * 100
                    $weightContract = ($projectTotalValue > 0)
                        ? ($valContract / $projectTotalValue) * 100
                        : 0;

                    // Data realisasi volume (Dari Query withSum)
                    $lastVol = (float) $item->last_week_vol;
                    $currVol = (float) $item->current_week_vol;
                    $totalVol = $lastVol + $currVol;

                    // Hitung progress fisik rasionya (0.0 s/d 1.0)
                    // Rumus: (Volume Realisasi / Volume Kontrak)
                    $lastProgressRatio = ($volContract > 0) ? ($lastVol / $volContract) : 0;
                    $currProgressRatio = ($volContract > 0) ? ($currVol / $volContract) : 0;
                    $totalProgressRatio = ($volContract > 0) ? ($totalVol / $volContract) : 0;

                    // Hitung bobot kemajuan (Weighted Progress)
                    // Rumus: Rasio Progress Fisik * Bobot Kontrak Item
                    $lastWeekWeight = $lastProgressRatio * $weightContract;
                    $currWeekWeight = $currProgressRatio * $weightContract;
                    $totalWeekWeight = $totalProgressRatio * $weightContract;

                    // Tentukan Nama Item (Sub Work atau Description)
                    $itemName = $item->sub_work_name ?? $item->description ?? 'Item Pekerjaan';

                    return (object) [
                        'name' => $itemName,
                        'unit' => $item->unit,

                        // Data Kontrak
                        'volume_contract' => $volContract,
                        'weight_contract' => $weightContract,

                        // Data Minggu Lalu
                        'last_week_vol' => $lastVol,
                        'last_week_weight' => $lastWeekWeight,

                        // Data Minggu Ini
                        'current_week_vol' => $currVol,
                        'current_week_weight' => $currWeekWeight,

                        // Data S/D Minggu Ini (Kumulatif)
                        'total_vol' => $totalVol,
                        'total_weight' => $totalWeekWeight,

                        // Progress Fisik Murni (%) untuk kolom paling kanan
                        'progress_percent' => $totalProgressRatio * 100,
                    ];
                });

                return (object) [
                    // Generate Kode Huruf (A, B, C) dari huruf pertama nama kategori
                    // 'code' => substr($categoryName ?? 'U', 0, 1),

                    // Generate Kode Huruf (A, B, C) versi ASCII
                    'code' => $categoryCode,
                    'name' => $categoryName ?? 'Pekerjaan Lainnya',
                    'items' => $formattedItems
                ];
            });

            $pdfData = [
                'project' => $project,
                'categories' => $formattedCategories,
                'weekNumber' => Carbon::parse($startDate)->weekOfYear,
                'periodStart' => Carbon::parse($startDate)->translatedFormat('d F Y'),
                'periodEnd' => Carbon::parse($endDate)->translatedFormat('d F Y'),
            ];

            $pdf = Pdf::loadView('pdf.weekly_reports', $pdfData);
            $pdf->setPaper('a4', 'landscape');

            $fileName = 'Laporan Mingguan - ' . ($project->job_name ?? 'Project') . ' - ' . $startDate . '.pdf';
            return $pdf->download($fileName);
        } elseif ($reportFormat === 'monthly_recap' && $type === 'pdf') {
            
            $startDate = $validated['date_from'];
            $endDate = $validated['date_to'];
            
            $projectTotalValue = $project->contract_value > 0 
                ? $project->contract_value 
                : $project->workItems()->sum('contract_value');

            $rawItems = $project->workItems()
                ->with(['template.parent.parent']) 
                
                // Hitung volume bulan lalu
                ->withSum(['activityLogs as last_month_vol' => function ($q) use ($startDate) {
                    $q->whereHas('dailyReport', function ($dr) use ($startDate) {
                        $dr->where('report_date', '<', $startDate);
                    });
                }], 'realized_volume')

                // Hitung volume bulan ini
                ->withSum(['activityLogs as current_month_vol' => function ($q) use ($startDate, $endDate) {
                    $q->whereHas('dailyReport', function ($dr) use ($startDate, $endDate) {
                        $dr->whereBetween('report_date', [$startDate, $endDate]);
                    });
                }], 'realized_volume')
                ->get();

            // Grouping
            $grouped = $rawItems->groupBy('work_name'); 
            $categoryCounter = 0;

            $formattedCategories = $grouped->map(function ($items, $categoryName) use ($projectTotalValue, &$categoryCounter) {
                
                $categoryCode = chr(65 + $categoryCounter);
                $categoryCounter++;

                $formattedItems = $items->map(function ($item) use ($projectTotalValue) {
                                       
                    $volContract = (float) $item->volume;
                    $valContract = (float) $item->contract_value; 
                    
                    $weightContract = ($projectTotalValue > 0) ? ($valContract / $projectTotalValue) * 100 : 0;

                    $lastVol = (float) $item->last_month_vol;
                    $currVol = (float) $item->current_month_vol;
                    $totalVol = $lastVol + $currVol;

                    $lastProgressRatio = ($volContract > 0) ? ($lastVol / $volContract) : 0;
                    $currProgressRatio = ($volContract > 0) ? ($currVol / $volContract) : 0;
                    $totalProgressRatio = ($volContract > 0) ? ($totalVol / $volContract) : 0;

                    $lastPeriodWeight = $lastProgressRatio * $weightContract;
                    $currPeriodWeight = $currProgressRatio * $weightContract;
                    $totalPeriodWeight = $totalProgressRatio * $weightContract;

                    $itemName = $item->sub_work_name ?? $item->description ?? 'Item Pekerjaan';

                    return (object) [
                        'name' => $itemName,
                        'unit' => $item->unit,
                        'volume_contract' => $volContract,
                        'weight_contract' => $weightContract,
                        
                        'last_period_vol' => $lastVol,
                        'last_period_weight' => $lastPeriodWeight,
                        
                        'current_period_vol' => $currVol,
                        'current_period_weight' => $currPeriodWeight,
                        
                        'total_vol' => $totalVol,
                        'total_weight' => $totalPeriodWeight,
                        
                        'progress_percent' => $totalProgressRatio * 100,
                    ];
                });

                return (object) [
                    'code' => $categoryCode,
                    'name' => $categoryName ?? 'Pekerjaan Lainnya',
                    'items' => $formattedItems
                ];
            });

            // Load view monthly
            $pdfData = [
                'project' => $project,
                'categories' => $formattedCategories,
                'monthName' => Carbon::parse($startDate)->translatedFormat('F Y'), 
                'periodStart' => Carbon::parse($startDate)->translatedFormat('d F Y'),
                'periodEnd' => Carbon::parse($endDate)->translatedFormat('d F Y'),
            ];

            // Load View Baru: monthly_reports
            $pdf = Pdf::loadView('pdf.monthly_reports', $pdfData);
            $pdf->setPaper('a4', 'landscape');
            return $pdf->download('Laporan Bulanan - ' . $startDate . '.pdf');
        }

        $projectName = $project->job_name ?? 'project';
        $dateString = now()->format('Y-m-d');

        $query = $project->dailyReports()->with([
            'submittedBy',
            'workActivities.creator',
            'workActivities.workItem',
            'workActivities.workItem.template.parent.parent',
        ]);

        $filterDateFrom = null;
        $filterDateTo = null;

        if ($request->filled('ids')) {
            $query->whereIn('id', $validated['ids']);
            $dateString = "selected-" . count($validated['ids']);

            $reportsForDate = $query->clone()->get();
            $filterDateFrom = $reportsForDate->min('report_date');
            $filterDateTo = $reportsForDate->max('report_date');
        } else {
            $filterDateFrom = $validated['date_from'] ?? null;
            $filterDateTo = $validated['date_to'] ?? null;

            if ($request->filled('date_from') && $request->filled('date_to')) {
                $query->whereBetween('report_date', [$filterDateFrom, $filterDateTo]);

                if ($filterDateFrom == $filterDateTo) {
                    $dateString = $filterDateFrom;
                } else {
                    $dateString = $filterDateFrom . '_sd_' . $filterDateTo;
                }
            }
        }

        $reports = $query->orderBy('report_date', 'asc')->get();
        $fileName = 'Laporan Harian - ' . $projectName . ' - ' . $dateString;

        if ($type === 'pdf') {
            $project->load([
                'teamMembers.user',
                'teamMembers.contact',
                'projectManager'
            ]);

            $startDate = $filterDateFrom ?? $project->start_date; // Fallback ke start project
            $endDate = $filterDateTo ?? now(); // Fallback ke hari ini

            $projectTotalValue = $project->contract_value > 0
                ? $project->contract_value
                : $project->workItems()->sum('contract_value');

            $rawItems = $project->workItems()
                ->with(['template.parent.parent'])
                // Hitung Volume 'Lalu' (Sebelum Start Date Filter)
                ->withSum(['activityLogs as last_period_vol' => function ($q) use ($startDate) {
                    $q->whereHas('dailyReport', function ($dr) use ($startDate) {
                        $dr->where('report_date', '<', $startDate);
                    });
                }], 'realized_volume')
                // Hitung Volume 'Ini' (Antara Start s/d End Date Filter)
                ->withSum(['activityLogs as current_period_vol' => function ($q) use ($startDate, $endDate) {
                    $q->whereHas('dailyReport', function ($dr) use ($startDate, $endDate) {
                        $dr->whereBetween('report_date', [$startDate, $endDate]);
                    });
                }], 'realized_volume')
                ->get();

            // Grouping Logic (Sama persis dengan Weekly/Monthly)
            $grouped = $rawItems->groupBy('work_name');
            $categoryCounter = 0;

            $formattedCategories = $grouped->map(function ($items, $categoryName) use ($projectTotalValue, &$categoryCounter) {
                $categoryCode = chr(65 + $categoryCounter);
                $categoryCounter++;

                $formattedItems = $items->map(function ($item) use ($projectTotalValue) {
                    $volContract = (float) $item->volume;
                    $valContract = (float) $item->contract_value;
                    $weightContract = ($projectTotalValue > 0) ? ($valContract / $projectTotalValue) * 100 : 0;

                    $lastVol = (float) $item->last_period_vol;
                    $currVol = (float) $item->current_period_vol;
                    $totalVol = $lastVol + $currVol;

                    // Progress Ratio
                    $lastProgressRatio = ($volContract > 0) ? ($lastVol / $volContract) : 0;
                    $currProgressRatio = ($volContract > 0) ? ($currVol / $volContract) : 0;
                    $totalProgressRatio = ($volContract > 0) ? ($totalVol / $volContract) : 0;

                    // Weighted Progress
                    $lastPeriodWeight = $lastProgressRatio * $weightContract;
                    $currPeriodWeight = $currProgressRatio * $weightContract;
                    $totalPeriodWeight = $totalProgressRatio * $weightContract;

                    // Tambahan Data Kerja Tambah / Kurang (Placeholder logic, sesuaikan jika ada kolom DB-nya)
                    // Di LPK Blade ada kolom Extra/Minus, kita set 0 dulu agar tidak error undefined
                    $extraVol = 0; $extraVal = 0;
                    $minusVol = 0; $minusVal = 0;

                    // Data Harga Satuan (Pecah material & jasa jika ada, atau pukul rata)
                    // Asumsi: unit_price mencakup material + jasa. Kita taruh di Material dulu atau bagi 2
                    // Di sini kita ambil dari unit_price, jasa kita nol-kan dulu (atau sesuaikan dengan DB kamu)
                    $materialPrice = $item->unit_price; 
                    $servicePrice = 0;

                    $itemName = $item->sub_work_name ?? $item->description ?? 'Item Pekerjaan';

                    return (object) [
                        'name' => $itemName,
                        'unit' => $item->unit,
                        'material_price' => $materialPrice,
                        'service_price' => $servicePrice,

                        'contract_volume' => $volContract,
                        'contract_value' => $valContract,
                        'weight_contract' => $weightContract,

                        'last_period_vol' => $lastVol,
                        'last_period_weight' => $lastPeriodWeight,

                        'current_period_vol' => $currVol,
                        'current_period_weight' => $currPeriodWeight,

                        'total_vol' => $totalVol,
                        'total_weight' => $totalPeriodWeight,
                        'progress_percent' => $totalProgressRatio * 100,

                        // Field LPK (Realization Value = total volume * harga satuan)
                        'realization_volume' => $totalVol,
                        'realization_value' => $totalVol * $item->unit_price,

                        'extra_volume' => $extraVol,
                        'extra_value' => $extraVal,
                        'minus_volume' => $minusVol,
                        'minus_value' => $minusVal,
                    ];
                });

                return (object) [
                    'code' => $categoryCode,
                    'name' => $categoryName ?? 'Pekerjaan Lainnya',
                    'items' => $formattedItems
                ];
            });

            $exportData = new DailyReportExportResource($project, $reports, $filterDateFrom, $filterDateTo);

            $viewData = $exportData->toArray($request);

            $viewData['project'] = $project;
            $viewData['reports'] = $reports;
            $viewData['categories'] = $formattedCategories;
            $viewData['filterDateFrom'] = $filterDateFrom;
            $viewData['filterDateTo'] = $filterDateTo;

            $pdf = Pdf::loadView('pdf.lpk', $viewData);

            $pdf->setPaper('a4', 'landscape');
            return $pdf->download($fileName . '.pdf');
        }
    }
}
