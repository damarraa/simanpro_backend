<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePdoRequest;
use App\Http\Requests\UpdatePdoRequest;
use App\Models\PdoTransaction;
use App\Models\Project;
use App\Models\User;
use App\Notifications\NewPdoRequestNotification;
use App\Notifications\PdoUpdatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Services\FcmService;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

class PdoController extends Controller
{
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
        $query = PdoTransaction::query()
            ->with(['project', 'pemohon', 'pemeriksa', 'direktur']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('no_pdo', 'like', "%{$search}%")
                    ->orWhereHas('project', function ($qProject) use ($search) {
                        $qProject->where('job_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->input('status')) {
            switch ($status) {
                case 'pending_finance':
                    $query->whereNull('pemeriksa_id');
                    break;
                case 'pending_director':
                    $query->whereNotNull('pemeriksa_id')->whereNull('direktur_id');
                    break;
                case 'approved':
                    $query->whereNotNull('direktur_id');
                    break;
                case 'my_request':
                    $query->where('pemohon_id', Auth::id());
                    break;
            }
        }

        if ($projectId = $request->input('project_id')) {
            $query->where('project_id', $projectId);
        }

        $sortField = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortField, $sortOrder);

        $perPage = $request->input('per_page', 10);
        $pdoList = $query->paginate($perPage);

        return response()->json([
            'message' => 'List Data PDO fetched successfully',
            'data' => $pdoList
        ]);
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
    public function store(StorePdoRequest $request)
    {
        $user = $request->user();

        if (!$user->hasRole('Project Manager')) {
            return response()->json(['message' => 'Hanya Project Manager yang dapat membuat pengajuan PDO.'], 403);
        }

        $validated = $request->validated();

        // try {
        //     $pdo = DB::transaction(function () use ($validated, $request, $user) {
        //         $bulanTahun = date('ym', strtotime($validated['tgl_pdo']));
        //         $lastPdo = PdoTransaction::where('no_pdo', 'like', "PDO-$bulanTahun-%")
        //             ->orderBy('id', 'desc')
        //             ->first();

        //         $lastNumber = $lastPdo ? intval(substr($lastPdo->no_pdo, -4)) : 0;
        //         $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        //         $noPdo = "PDO-$bulanTahun-$newNumber";

        //         $evidenPath = null;
        //         if ($request->hasFile('eviden_bon')) {
        //             $file = $request->file('eviden_bon');
        //             $project = Project::findOrFail($validated['project_id']);

        //             $safeNoPdo = str_replace(['/', '\\'], '-', $noPdo);
        //             $ext = strtolower($file->getClientOriginalExtension());

        //             // Format Nama File: TGL-PROJ_ID-NO_PDO.ext
        //             $dateString = date('Ymd', strtotime($validated['tgl_pdo']));
        //             $filename = "{$dateString}-{$project->id}-{$safeNoPdo}.{$ext}";

        //             $destinationFolder = public_path("storage/pdo-eviden/{$project->id}");

        //             if (!File::exists($destinationFolder)) {
        //                 File::makeDirectory($destinationFolder, 0775, true, true);
        //             }

        //             $destinationPath = "{$destinationFolder}/{$filename}";

        //             if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
        //                 $image = null;
        //                 switch ($ext) {
        //                     case 'jpg':
        //                     case 'jpeg':
        //                         $image = imagecreatefromjpeg($file->getRealPath());
        //                         break;
        //                     case 'png':
        //                         $image = imagecreatefrompng($file->getRealPath());
        //                         break;
        //                     case 'webp':
        //                         $image = imagecreatefromwebp($file->getRealPath());
        //                         break;
        //                 }

        //                 if ($image) {
        //                     $width = imagesx($image);
        //                     $height = imagesy($image);
        //                     $newWidth = 1080;
        //                     if ($width > $newWidth) {
        //                         $newHeight = round(($newWidth / $width) * $height);
        //                     } else {
        //                         $newWidth = $width;
        //                         $newHeight = $height;
        //                     }

        //                     $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

        //                     if (in_array($ext, ['png', 'webp'])) {
        //                         imagealphablending($resizedImage, false);
        //                         imagesavealpha($resizedImage, true);
        //                     }

        //                     imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        //                     if ($ext == 'png') {
        //                         imagepng($resizedImage, $destinationPath, 8);
        //                     } elseif ($ext == 'webp') {
        //                         imagewebp($resizedImage, $destinationPath, 80);
        //                     } else {
        //                         imagejpeg($resizedImage, $destinationPath, 75);
        //                     }

        //                     imagedestroy($image);
        //                     imagedestroy($resizedImage);
        //                 }
        //             } else {
        //                 $file->move($destinationFolder, $filename);
        //             }
        //             $evidenPath = "pdo-eviden/{$project->id}/{$filename}";
        //         }

        //         $pdo = PdoTransaction::create([
        //             'no_pdo' => $noPdo,
        //             'tgl_pdo' => $validated['tgl_pdo'],
        //             'project_id' => $validated['project_id'],
        //             'pemohon_id' => $user->id,
        //             'eviden_bon_path' => $evidenPath,
        //             'total_jumlah' => 0,
        //         ]);

        //         $grandTotal = 0;

        //         foreach ($validated['items'] as $item) {
        //             $subtotal = $item['volume'] * $item['harga_satuan'];

        //             $pdo->items()->create([
        //                 'uraian' => $item['uraian'],
        //                 'volume' => $item['volume'],
        //                 'satuan' => $item['satuan'],
        //                 'harga_satuan' => $item['harga_satuan'],
        //                 'jumlah' => $subtotal
        //             ]);

        //             $grandTotal += $subtotal;
        //         }

        //         $pdo->update(['total_jumlah' => $grandTotal]);
        //         $pdo->load(['items', 'project', 'pemohon']);

        //         return $pdo;
        //     });

        //     $financeTeam = User::role('Logistic')->with('fcmTokens')->get();

        //     if ($financeTeam->isNotEmpty()) {
        //         try {
        //             Notification::send($financeTeam, new NewPdoRequestNotification($pdo));
        //         } catch (\Exception $e) {
        //             \Log::error("Web Notification PDO Fail: " . $e->getMessage());
        //         }

        //         $formattedAmount = "Rp " . number_format($pdo->total_jumlah, 0, ',', '.');

        //         $notificationPayload = [
        //             'title' => 'Pengajuan PDO Baru ðŸ’¸',
        //             'body' => "Project: {$pdo->project->job_name} | Total: {$formattedAmount}",
        //         ];

        //         $dataPayload = [
        //             'type' => 'pdo_request',
        //             'id' => (string) $pdo->id,
        //             'action' => 'review_finance'
        //         ];

        //         foreach ($financeTeam as $financeUser) {
        //             $tokens = $financeUser->fcmTokens->pluck('token')->toArray();

        //             if (!empty($tokens)) {
        //                 foreach ($tokens as $token) {
        //                     try {
        //                         $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
        //                     } catch (\Exception $e) {
        //                         \Log::warning("FCM PDO Fail to {$financeUser->name}: " . $e->getMessage());
        //                     }
        //                 }
        //             }
        //         }
        //     }

        //     return response()->json([
        //         'message' => 'PDO berhasil dibuat',
        //         'data' => $pdo
        //     ], 201);

        // } catch (\Exception $e) {
        //     return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        // }

        try {
            $pdo = DB::transaction(function () use ($validated, $request, $user) {
                $bulanTahun = date('ym', strtotime($validated['tgl_pdo']));
                $lastPdo = PdoTransaction::where('no_pdo', 'like', "PDO-$bulanTahun-%")
                    ->orderBy('id', 'desc')
                    ->first();

                $lastNumber = $lastPdo ? intval(substr($lastPdo->no_pdo, -4)) : 0;
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
                $noPdo = "PDO-$bulanTahun-$newNumber";

                $uploadedPaths = [];

                if ($request->hasFile('eviden_bon')) {
                    $files = $request->file('eviden_bon');
                    if (!is_array($files)) {
                        $files = [$files];
                    }

                    $project = Project::findOrFail($validated['project_id']);
                    $safeNoPdo = str_replace(['/', '\\'], '-', $noPdo);
                    
                    $destinationFolder = public_path("storage/pdo-eviden/{$project->id}");
                    if (!File::exists($destinationFolder)) {
                        File::makeDirectory($destinationFolder, 0775, true, true);
                    }

                    foreach ($files as $index => $file) {
                        $ext = strtolower($file->getClientOriginalExtension());
                        $dateString = date('Ymd', strtotime($validated['tgl_pdo']));
                        
                        $filename = "{$dateString}-{$project->id}-{$safeNoPdo}-{$index}.{$ext}";
                        $destinationPath = "{$destinationFolder}/{$filename}";

                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                            $image = null;
                            switch ($ext) {
                                case 'jpg':
                                case 'jpeg': $image = imagecreatefromjpeg($file->getRealPath()); break;
                                case 'png':  $image = imagecreatefrompng($file->getRealPath()); break;
                                case 'webp': $image = imagecreatefromwebp($file->getRealPath()); break;
                            }

                            if ($image) {
                                $width = imagesx($image);
                                $height = imagesy($image);
                                $newWidth = 1080;
                                
                                $newHeight = ($width > $newWidth) ? round(($newWidth / $width) * $height) : $height;
                                $newWidth = ($width > $newWidth) ? $newWidth : $width;

                                $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

                                if (in_array($ext, ['png', 'webp'])) {
                                    imagealphablending($resizedImage, false);
                                    imagesavealpha($resizedImage, true);
                                }

                                imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                                if ($ext == 'png') {
                                    imagepng($resizedImage, $destinationPath, 8);
                                } elseif ($ext == 'webp') {
                                    imagewebp($resizedImage, $destinationPath, 80);
                                } else {
                                    imagejpeg($resizedImage, $destinationPath, 75);
                                }

                                imagedestroy($image);
                                imagedestroy($resizedImage);
                            } else {
                                $file->move($destinationFolder, $filename); 
                            }
                        } else {
                            $file->move($destinationFolder, $filename);
                        }

                        $uploadedPaths[] = "pdo-eviden/{$project->id}/{$filename}";
                    }
                }

                $jsonPaths = !empty($uploadedPaths) ? json_encode($uploadedPaths) : null;

                $pdo = PdoTransaction::create([
                    'no_pdo' => $noPdo,
                    'tgl_pdo' => $validated['tgl_pdo'],
                    'project_id' => $validated['project_id'],
                    'pemohon_id' => $user->id,
                    'eviden_bon_path' => $jsonPaths,
                    'total_jumlah' => 0,
                ]);

                $grandTotal = 0;

                foreach ($validated['items'] as $item) {
                    $subtotal = $item['volume'] * $item['harga_satuan'];

                    $pdo->items()->create([
                        'uraian' => $item['uraian'],
                        'volume' => $item['volume'],
                        'satuan' => $item['satuan'],
                        'harga_satuan' => $item['harga_satuan'],
                        'jumlah' => $subtotal
                    ]);

                    $grandTotal += $subtotal;
                }

                $pdo->update(['total_jumlah' => $grandTotal]);
                $pdo->load(['items', 'project', 'pemohon']);

                return $pdo;
            });

            $financeTeam = User::role('Logistic')->with('fcmTokens')->get();

            if ($financeTeam->isNotEmpty()) {
                try {
                    Notification::send($financeTeam, new NewPdoRequestNotification($pdo));
                } catch (\Exception $e) {
                    \Log::error("Web Notification PDO Fail: " . $e->getMessage());
                }

                $formattedAmount = "Rp " . number_format($pdo->total_jumlah, 0, ',', '.');

                $notificationPayload = [
                    'title' => 'Pengajuan PDO Baru ðŸ’¸',
                    'body' => "Project: {$pdo->project->job_name} | Total: {$formattedAmount}",
                ];

                $dataPayload = [
                    'type' => 'pdo_request',
                    'id' => (string) $pdo->id,
                    'action' => 'review_finance'
                ];

                foreach ($financeTeam as $financeUser) {
                    $tokens = $financeUser->fcmTokens->pluck('token')->toArray();

                    if (!empty($tokens)) {
                        foreach ($tokens as $token) {
                            try {
                                $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                            } catch (\Exception $e) {
                                \Log::warning("FCM PDO Fail to {$financeUser->name}: " . $e->getMessage());
                            }
                        }
                    }
                }
            }

            return response()->json([
                'message' => 'PDO berhasil dibuat',
                'data' => $pdo
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pdo = PdoTransaction::with([
            'items',
            'project',
            'pemohon',
            'pemeriksa',
            'direktur'
        ])->findOrFail($id);

        return response()->json(['data' => $pdo]);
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
    public function update(UpdatePdoRequest $request, string $id)
    {
        // DEBUG 1: Pintu Masuk
        Log::info("========================================");
        Log::info("--- START UPDATE PDO ID: $id ---");
        Log::info("========================================");

        $user = Auth::user();
        Log::info("User requesting: " . ($user ? $user->name : 'Unauthenticated'));

        try {
            $pdo = PdoTransaction::findOrFail($id);
        } catch (\Exception $e) {
            Log::error("PDO ID $id not found!");
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // Authorization Check
        if ($pdo->pemohon_id !== $user->id && !$user->hasRole('Project Manager')) {
            Log::warning("Access Denied. User ID {$user->id} is not Owner/PM.");
            return response()->json(['message' => 'Anda tidak berhak mengedit dokumen ini.'], 403);
        }

        if ($pdo->pemeriksa_id !== null) {
            Log::warning("Edit Rejected. PDO $id already checked by Finance.");
            return response()->json(['message' => 'Dokumen sudah diperiksa Finance, tidak dapat diedit lagi.'], 422);
        }

        // Kalau sampai sini log muncul, berarti Request Validasi LOLOS.
        $validated = $request->validated();
        Log::info("Validation Passed. Proceeding to Transaction.");

        try {
            // 1. DATABASE TRANSACTION
            $updatedPdo = DB::transaction(function () use ($validated, $request, $pdo) {

                // LOGIC IMAGE
                if ($request->hasFile('eviden_bon')) {
                    Log::info("Processing Image Upload...");

                    if ($pdo->eviden_bon_path && File::exists(public_path('storage/' . $pdo->eviden_bon_path))) {
                        File::delete(public_path('storage/' . $pdo->eviden_bon_path));
                    }

                    $file = $request->file('eviden_bon');
                    $project = Project::findOrFail($validated['project_id']);

                    $safeNoPdo = str_replace(['/', '\\'], '-', $pdo->no_pdo);
                    $ext = strtolower($file->getClientOriginalExtension());
                    $timestamp = time();
                    $dateString = date('Ymd', strtotime($validated['tgl_pdo']));
                    $filename = "{$dateString}-{$project->id}-{$safeNoPdo}-{$timestamp}.{$ext}";

                    $destinationFolder = public_path("storage/pdo-eviden/{$project->id}");
                    if (!File::exists($destinationFolder)) {
                        File::makeDirectory($destinationFolder, 0775, true, true);
                    }

                    $destinationPath = "{$destinationFolder}/{$filename}";

                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $image = null;
                        switch ($ext) {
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

                            if ($width > $newWidth) {
                                $newHeight = round(($newWidth / $width) * $height);
                            } else {
                                $newWidth = $width;
                                $newHeight = $height;
                            }

                            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

                            if (in_array($ext, ['png', 'webp'])) {
                                imagealphablending($resizedImage, false);
                                imagesavealpha($resizedImage, true);
                            }

                            imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                            if ($ext == 'png') {
                                imagepng($resizedImage, $destinationPath, 8);
                            } elseif ($ext == 'webp') {
                                imagewebp($resizedImage, $destinationPath, 80);
                            } else {
                                imagejpeg($resizedImage, $destinationPath, 75);
                            }

                            imagedestroy($image);
                            imagedestroy($resizedImage);
                        }
                    } else {
                        $file->move($destinationFolder, $filename);
                    }

                    $pdo->eviden_bon_path = "pdo-eviden/{$project->id}/{$filename}";
                }

                $pdo->tgl_pdo = $validated['tgl_pdo'];
                $pdo->project_id = $validated['project_id'];
                $pdo->save();

                $pdo->items()->delete();

                $grandTotal = 0;
                foreach ($validated['items'] as $item) {
                    $subtotal = $item['volume'] * $item['harga_satuan'];

                    $pdo->items()->create([
                        'uraian' => $item['uraian'],
                        'volume' => $item['volume'],
                        'satuan' => $item['satuan'],
                        'harga_satuan' => $item['harga_satuan'],
                        'jumlah' => $subtotal
                    ]);

                    $grandTotal += $subtotal;
                }

                $pdo->update(['total_jumlah' => $grandTotal]);

                return $pdo->fresh()->load('items', 'project', 'pemohon');
            });

            Log::info("Transaction Commit Success. Updated PDO ID: " . $updatedPdo->id);

            // 2. NOTIFICATION DEBUGGING
            $isDifferentUser = $updatedPdo->pemohon_id !== $user->id;

            Log::info("Notification Check:");
            Log::info("- Actor: {$user->name} (ID: {$user->id})");
            Log::info("- Owner: {$updatedPdo->pemohon->name} (ID: {$updatedPdo->pemohon_id})");
            Log::info("- Is Different? " . ($isDifferentUser ? 'YES' : 'NO'));

            if ($isDifferentUser) {
                $targetUser = $updatedPdo->pemohon;

                if ($targetUser) {
                    // A. Web Notification
                    try {
                        Log::info("Sending Web Notif to: {$targetUser->email}");
                        Notification::send($targetUser, new PdoUpdatedNotification($updatedPdo, $user));
                        Log::info("Web Notif Sent.");
                    } catch (\Exception $e) {
                        Log::error("Web Notif Error: " . $e->getMessage());
                    }

                    // B. FCM Notification
                    // Cek apakah relasi fcmTokens terload atau query ulang
                    $tokens = $targetUser->fcmTokens()->pluck('token')->toArray();
                    Log::info("FCM Tokens count: " . count($tokens));

                    if (!empty($tokens)) {
                        $notificationPayload = [
                            'title' => 'Update Dokumen PDO 📝',
                            'body' => "PDO {$updatedPdo->no_pdo} telah diperbarui oleh {$user->name}",
                        ];
                        $dataPayload = [
                            'type' => 'pdo_update',
                            'id' => (string) $updatedPdo->id,
                            'action' => 'view_detail'
                        ];

                        foreach ($tokens as $token) {
                            try {
                                // Pastikan service fcmService ada
                                $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                                Log::info("FCM Sent to token ending in " . substr($token, -5));
                            } catch (\Exception $e) {
                                Log::warning("FCM Error: " . $e->getMessage());
                            }
                        }
                    } else {
                        Log::warning("Target user has NO FCM tokens.");
                    }
                } else {
                    Log::warning("Target User is null.");
                }
            } else {
                Log::info("Notification Skipped (Actor == Owner).");
            }

            return response()->json([
                'message' => 'PDO berhasil diperbarui',
                'data' => $updatedPdo
            ]);

        } catch (\Exception $e) {
            Log::error("CRITICAL UPDATE ERROR: " . $e->getMessage());
            Log::error($e->getTraceAsString()); // Ini akan memberitahu baris mana yang error
            return response()->json(['message' => 'Gagal update: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Approval Finance.
     */
    public function approveFinance(Request $request, string $id)
    {
        $user = Auth::user();

        if (!$user->hasAnyRole(['Finance', 'Logistic'])) {
            Log::warning("Unauthorized access by user ID {$user->id}");
            return response()->json(['message' => 'Hanya tim Finance yang dapat melakukan pemeriksaan.'], 403);
        }

        $rejectedItemIds = $request->input('rejected_item_ids', []);

        try {
            $pdo = DB::transaction(function () use ($id, $user, $rejectedItemIds) {
                $pdo = PdoTransaction::findOrFail($id);
                $direktur = User::role('Direktur')->where('is_active', true)->first();

                if (!empty($rejectedItemIds)) {
                    $pdo->items()
                        ->whereIn('id', $rejectedItemIds)
                        ->update(['status' => 'REJECTED']);
                }

                $pdo->items()
                    ->whereNotIn('id', $rejectedItemIds)
                    ->update(['status' => 'APPROVED']);

                $newTotal = $pdo->items()->where('status', 'APPROVED')->sum('jumlah');

                $updateData = [
                    'pemeriksa_id' => $user->id,
                    'total_jumlah' => $newTotal,
                    'status' => 'APPROVED_BY_FINANCE',
                ];

                if ($direktur) {
                    $updateData['direktur_id'] = $direktur->id;
                }

                $pdo->update($updateData);
                return $pdo->fresh(['pemeriksa', 'direktur', 'pemohon', 'project']);
            });

            $targetUser = $pdo->pemohon;

            if ($targetUser) {
                try {
                    Notification::send($targetUser, new PdoUpdatedNotification($pdo, $user));
                } catch (\Exception $e) {
                    Log::error("Web Notif Fail: " . $e->getMessage());
                }

                $statusMsg = $pdo->direktur_id ? 'Disetujui & TTD Otomatis' : 'Diperiksa Finance';
                if (count($rejectedItemIds) > 0) {
                    $statusMsg .= " (Dengan " . count($rejectedItemIds) . " item ditolak)";
                }

                $notificationPayload = [
                    'title' => 'PDO Diperiksa Finance ✅',
                    'body' => "PDO {$pdo->no_pdo} telah {$statusMsg} oleh {$user->name}",
                ];

                $dataPayload = [
                    'type' => 'pdo_update',
                    'id' => (string) $pdo->id,
                    'action' => 'view_detail'
                ];

                $tokens = $targetUser->fcmTokens()->pluck('token')->toArray();

                if (!empty($tokens)) {
                    foreach ($tokens as $token) {
                        try {
                            $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                            Log::info("FCM Sent to token ending " . substr($token, -5));
                        } catch (\Exception $e) {
                            Log::warning("FCM Fail: " . $e->getMessage());
                        }
                    }
                } else {
                    Log::warning("Pemohon has no FCM tokens.");
                }
            } else {
                Log::warning("Pemohon data not found (User might be deleted).");
            }

            $message = 'PDO berhasil diperiksa.';
            if (count($rejectedItemIds) > 0) {
                $message .= ' Beberapa item telah ditolak.';
            }

            return response()->json([
                'message' => $message,
                'data' => $pdo
            ]);

        } catch (\Exception $e) {
            Log::error("Error Approve Finance PDO ID $id: " . $e->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan sistem.'], 500);
        }
    }

    /**
     * Approval Direktur.
     */
    public function approveDirector(string $id)
    {
        $user = Auth::user();

        if (!$user->hasRole('Direktur')) {
            return response()->json(['message' => 'Hanya Direktur yang dapat menyetujui PDO.'], 403);
        }

        $pdo = PdoTransaction::findOrFail($id);
        if (!$pdo->pemeriksa_id) {
            return response()->json(['message' => 'Dokumen belum diperiksa oleh Finance.'], 422);
        }

        $pdo->update([
            'direktur_id' => $user->id
        ]);

        return response()->json(['message' => 'PDO berhasil disetujui Direktur.', 'data' => $pdo]);
    }

    /**
     * Export PDF.
     */
    public function exportPDF(string $id)
    {
        $pdo = PdoTransaction::with(['items', 'project', 'pemohon', 'pemeriksa', 'direktur'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.pdo', compact('pdo'));
        $pdf->setPaper('a4', 'portrait');
        $cleanFileName = preg_replace('/[^A-Za-z0-9\-]/', '_', $pdo->no_pdo);
        return $pdf->download($cleanFileName . '.pdf');
    }
}
