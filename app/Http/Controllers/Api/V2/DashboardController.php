<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Project;
use App\Models\Tool;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        // 1. Stats Users
        // Kita hitung Total dan yang Active
        $usersStats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
        ];

        // 2. Stats Projects
        // Asumsi status 'ON PROGRESS' atau 'ONGOING'. Sesuaikan string-nya dengan database kamu.
        $projectsStats = [
            'total' => Project::count(),
            'ongoing' => Project::where('status', 'On-Progress')->count(),
            // Opsional: Hitung nilai kontrak total proyek aktif (Raw SQL agar cepat)
            'total_value' => Project::where('status', 'On-Progress')->sum('contract_value')
        ];

        // 3. Stats Tools
        // Menghitung alat yang kondisinya bagus
        $toolsStats = [
            'total' => Tool::count(),
            'good_condition' => Tool::where('condition', 'Baik')->count(),
        ];

        // 4. Stats Materials
        // Note: Ini menghitung Jenis Material (SKU). 
        // Jika ingin menghitung total stok fisik, kita butuh relasi 'inventoryStocks'
        $materialsStats = [
            'total_sku' => Material::count(),
            // Misal: Material yang termasuk DPT (Daftar Penyedia Terseleksi?) / Priority
            'dpt_items' => Material::where('is_dpt', true)->count(),
        ];

        // 5. Stats Vehicles
        // Menghitung kendaraan dan alert pajak/kir yang akan expired (misal 30 hari ke depan)
        $vehiclesStats = [
            'total' => Vehicle::count(),
            'active' => Vehicle::where('status', 'Available')->count(),
            'needs_attention' => Vehicle::where('status', 'Maintenance')
                ->orWhere('tax_due_date', '<', now()->addDays(30))
                ->count()
        ];

        return response()->json([
            'message' => 'Dashboard stats retrieved successfully',
            'data' => [
                'users' => $usersStats,
                'projects' => $projectsStats,
                'tools' => $toolsStats,
                'materials' => $materialsStats,
                'vehicles' => $vehiclesStats,
            ]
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
    public function store(Request $request)
    {
        //
    }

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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
