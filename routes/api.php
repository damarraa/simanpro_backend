<?php

use App\Http\Controllers\Api\V1\AssetAssignmentController;
use App\Http\Controllers\Api\V1\AssetLocationController;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\NewPasswordController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Auth\RoleManagementController;
use App\Http\Controllers\Api\V1\Auth\UserManagementController;
use App\Http\Controllers\Api\V1\ClientController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\DailyProjectReportController;
use App\Http\Controllers\Api\V1\InventoryStockController;
use App\Http\Controllers\Api\V1\JobTypeController;
use App\Http\Controllers\Api\V1\ListController;
use App\Http\Controllers\Api\V1\MaintenanceLogController;
use App\Http\Controllers\Api\V1\MaterialController;
use App\Http\Controllers\Api\V1\MaterialRequisitionController;
use App\Http\Controllers\Api\V1\PermissionController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\ProjectExpenseController;
use App\Http\Controllers\Api\V1\ProjectTeamController;
use App\Http\Controllers\Api\V1\ProjectWorkItemController;
use App\Http\Controllers\Api\V1\PurchaseOrderController;
use App\Http\Controllers\Api\V1\RoleController;
use App\Http\Controllers\Api\V1\StockMovementController;
use App\Http\Controllers\Api\V1\SupplierController;
use App\Http\Controllers\Api\V1\ToolController;
use App\Http\Controllers\Api\V1\ToolRequisitionController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\VehicleAssignmentController;
use App\Http\Controllers\Api\V1\VehicleController;
use App\Http\Controllers\Api\V1\VehicleRequisitionController;
use App\Http\Controllers\Api\V1\WarehouseController;
use App\Http\Controllers\Api\V1\WorkActivityLogController;
use App\Http\Controllers\Api\V1\SubWorkController;
use App\Http\Controllers\Api\V1\WorkController;
use App\Http\Controllers\Api\V1\WorkTypeController;
use App\Http\Controllers\Api\V1\InventoryToolController;
use App\Http\Controllers\Api\V2\AttendanceController;
use App\Http\Controllers\Api\V2\DashboardController;
use App\Http\Controllers\Api\V2\DepartmentController;
use App\Http\Controllers\Api\V2\FcmTokenController;
use App\Http\Controllers\Api\V2\LeaveRequestController;
use App\Http\Controllers\Api\V2\OfficeLocationController;
use App\Http\Controllers\Api\V2\PayrollController;
use App\Http\Controllers\Api\V2\PdoController;
use App\Http\Controllers\Api\V2\WorkTemplateController;
use App\Http\Controllers\NotificationController;
use App\Http\Resources\ProfileResource;
use App\Models\VehicleAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Endpoint Otentikasi (Publik)
 */
Route::post('/v1/login', [LoginController::class, 'login']);
Route::post('/v1/register', [RegisterController::class, 'register']);
Route::post('/v1/forgot-password', [NewPasswordController::class, 'forgotPassword']);
Route::post('/v1/reset-password', [NewPasswordController::class, 'reset']);

Route::get('/version', function () {
    return response()->json([
        "latest_version" => "2.2.2",
        "force_update" => true,
        "apk_url" => "https://be.simanpro.prisan.co.id/apk/simanpro-v.2.2.2.apk"
    ]);
});


/**
 * Endpoint wajib terotentikasi
 */
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

    Route::prefix('v2')->group(function () {
        Route::post('/fcm-token', [FcmTokenController::class, 'store']);
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::apiResource('work-templates', WorkTemplateController::class);

        Route::get('attendance/history', [AttendanceController::class, 'index']);
        Route::post('attendance/check-in', [AttendanceController::class, 'checkIn']);
        Route::post('attendance/check-out', [AttendanceController::class, 'checkOut']);

        Route::apiResource('departments', DepartmentController::class);
        Route::apiResource('payrolls', PayrollController::class);
        Route::apiResource('office-locations', OfficeLocationController::class);
        Route::apiResource('pdos', PdoController::class);
        Route::get('pdos/{id}/export', [PdoController::class, 'exportPDF']);
        Route::put('pdos/{id}/approve-finance', [PdoController::class, 'approveFinance']);
        Route::put('pdos/{id}/approve-director', [PdoController::class, 'approveDirector']);

        Route::prefix('leaves')->group(function () {
            Route::get('/', [LeaveRequestController::class, 'index']);
            Route::post('/', [LeaveRequestController::class, 'store']);
            Route::get('/{leaveRequest}', [LeaveRequestController::class, 'show']);
            Route::put('/{leaveRequest}/approval', [LeaveRequestController::class, 'approval']);
            Route::get('/{leaveRequest}/export', [LeaveRequestController::class, 'export']);
        });
    });

    Route::prefix('v1')->group(function () {
        // --- Otentikasi ---
        Route::post('logout', [LoginController::class, 'logout']);
        Route::get('user', function (Request $request) {
            // return $request->user()->load('roles');
            return new ProfileResource($request->user()->load('roles'));
        });

        // -- Modul Projects ---
        Route::apiResource('projects', ProjectController::class);
        Route::apiResource('job-types', JobTypeController::class);
        // Akomodasi create dari laporan harian
        Route::post('projects/{project}/work-items/create-from-activity', [ProjectWorkItemController::class, 'storeFromActivity']);
        Route::apiResource('projects.work-items', ProjectWorkItemController::class)
            ->scoped()
            ->shallow();
        Route::apiResource('projects.daily-reports', DailyProjectReportController::class)
            ->scoped()
            ->shallow();
        Route::apiResource('daily-reports.activity-logs', WorkActivityLogController::class)
            ->scoped()
            ->shallow();
        // Export
        Route::get('projects/{project}/daily-reports/export', [DailyProjectReportController::class, 'export']);
        Route::apiResource('projects.expenses', ProjectExpenseController::class)
            ->scoped()
            ->shallow();

        Route::apiResource('works', WorkController::class)->only(['index', 'store']);
        Route::apiResource('work-types', WorkTypeController::class);
        Route::get('works/{work}/sub-works', [SubWorkController::class, 'index']);
        Route::post('works/{work}/sub-works', [SubWorkController::class, 'store']);

        // Manajemen tim proyek
        Route::get('projects/{project}/team', [ProjectTeamController::class, 'index']);
        Route::post('projects/{project}/team', [ProjectTeamController::class, 'store']);
        Route::delete('projects/{project}/team/{projectTeamMember}', [ProjectTeamController::class, 'destroy']);

        // Original
        // Route::post('project-team', [ProjectTeamController::class, 'store']);
        // Route::delete('projects/{project}/team/{user}', [ProjectTeamController::class, 'destroy']);

        // Manajemen penugasan kendaraan dan alat berat
        Route::get('projects/{project}/vehicle-requisitions', [VehicleRequisitionController::class, 'indexByProject']);
        Route::get('vehicle-requisitions/{vehicleRequisition}/export', [VehicleRequisitionController::class, 'export']);
        Route::get('vehicle-assignments/{vehicleAssignment}/export', [VehicleAssignmentController::class, 'export']);
        Route::get('projects/{project}/vehicle-assignments', [ProjectController::class, 'vehicleAssignments']);

        // --- Modul Inventory & Materials ---
        Route::apiResource('tools', ToolController::class);
        Route::apiResource('materials', MaterialController::class);
        Route::apiResource('suppliers', SupplierController::class);
        Route::apiResource('warehouses', WarehouseController::class);
        // Nested route
        Route::apiResource('warehouses.inventory-stocks', InventoryStockController::class)->only(['index']);
        Route::apiResource('warehouses.inventory-tools', InventoryToolController::class)->only(['index']);
        Route::apiResource('tools.asset-locations', AssetLocationController::class)->only(['index', 'store']);
        Route::apiResource('tools.asset-assignments', AssetAssignmentController::class)->only(['index', 'store']);
        // Log pergerakan stok
        Route::apiResource('stock-movements', StockMovementController::class)->only(['index', 'show', 'store']);
        Route::get('inventory-check', [InventoryStockController::class, 'checkStock']);
        // Request material
        Route::apiResource('projects.material-requisitions', MaterialRequisitionController::class)
            ->scoped()
            ->shallow();
        Route::apiResource('material-requisitions', MaterialRequisitionController::class)
            ->scoped()
            ->shallow();
        Route::get('projects/{project}/material-requisitions', [MaterialRequisitionController::class, 'indexForProject']);
        Route::get('projects/{project}/material-requisitions/{materialRequisition}/export', [MaterialRequisitionController::class, 'export']);
        // Request tool
        Route::apiResource('projects.tool-requisitions', ToolRequisitionController::class);
        Route::get('projects/{project}/tool-requisitions', [ToolRequisitionController::class, 'indexForProject']);
        Route::get('projects/{project}/tool-requisitions/{toolRequisition}/export', [ToolRequisitionController::class, 'export']);
        Route::apiResource('tool-requisitions', ToolRequisitionController::class);
        // Request vehicle
        Route::apiResource('vehicle-requisitions', VehicleRequisitionController::class);

        // --- Modul Finance ---
        Route::apiResource('purchase-orders', PurchaseOrderController::class);

        // --- Modul Kendaraan & Alat Berat ---
        Route::apiResource('vehicles', VehicleController::class);
        // Nested route
        Route::apiResource('vehicles.maintenance-logs', MaintenanceLogController::class);
        // Tanpa route binding, update flow vehicle requisition ke vehicle assignment
        Route::apiResource('vehicle-assignments', VehicleAssignmentController::class);
        Route::post('vehicle-assignments/bulk', [VehicleAssignmentController::class, 'storeBulk']);
        // Route::apiResource('vehicles.vehicle-assignments', VehicleAssignmentController::class);
        Route::apiResource('vehicles.vehicle-assignments', VehicleAssignmentController::class)
            ->scoped()
            ->shallow();
        // All vehicle assignment
        Route::get('vehicle-assignments', [VehicleAssignmentController::class, 'index']);
        Route::get('projects/{project}/vehicle-assignments', [VehicleAssignmentController::class, 'byProject']);
        Route::get('vehicle-availability/{vehicle}', [VehicleController::class, 'checkAvailability']);

        // --- Modul User & Manajemen Hak Akses ---
        Route::apiResource('clients', ClientController::class);
        Route::apiResource('contacts', ContactController::class);
        Route::apiResource('users', UserController::class);

        Route::get('permissions', [RoleManagementController::class, 'getPermissions'])
            ->middleware('can:view_any::role');
        Route::apiResource('roles', RoleManagementController::class)
            ->middleware('can:view_any::role');
        Route::apiResource('employees', UserManagementController::class)
            ->middleware('can:view_any::role');

        // Route::apiResource('roles', RoleController::class);
        // Route::get('permissions', [PermissionController::class, 'index']);

        // --- Utility Endpoints (Dropdown) ---
        Route::prefix('lists')->controller(ListController::class)->group(function () {
            Route::get('/clients', 'clients');
            Route::get('/contacts', 'contacts');
            Route::get('/warehouses', 'warehouses');
            Route::get('/project-managers', 'projectManagers');
            Route::get('/projects', 'projects');
            Route::get('/materials', 'materials');
            Route::get('/suppliers', 'suppliers');
            Route::get('/vehicles', 'vehicles');
            Route::get('/tools', 'tools');
            Route::get('/users', 'users');
            Route::get('/users-by-role/{roleName}', 'usersByRole');
            Route::get('/labor-types', 'laborTypes');
        });

    });
});

/**
 * Original Version
 */
// --- Otentikasi ---
// Route::post('/v1/logout', [LoginController::class, 'logout']);
// Route::get('/v1/user', function (Request $request) {
//     return $request->user()->load('roles');
// });

// -- Modul Projects ---
// Route::apiResource('/v1/projects', ProjectController::class);
// Route::apiResource('/v1/job-types', JobTypeController::class);
// Route::apiResource('projects.work-items', ProjectWorkItemController::class)
//     ->scoped()
//     ->shallow();
// Route::apiResource('projects.daily-reports', DailyProjectReportController::class)
//     ->scoped()
//     ->shallow();
// Route::apiResource('daily-reports.activity-logs', WorkActivityLogController::class)
//     ->scoped()
//     ->shallow();
// Route::apiResource('projects.expenses', ProjectExpenseController::class)
//     ->scoped()
//     ->shallow();

// --- Modul Inventory & Materials ---
// Route::apiResource('/v1/tools', ToolController::class);
// Route::apiResource('/v1/materials', MaterialController::class);
// Route::apiResource('/v1/suppliers', SupplierController::class);
// Route::apiResource('/v1/warehouses', WarehouseController::class);
// Log pergerakan stok
// Route::apiResource('/v1/stock-movements', StockMovementController::class)->only(['index', 'show', 'store']);
// Route::apiResource('/v1/asset-assignments', AssetAssignmentController::class);

// --- Modul Kendaraan & Alat Berat ---
// Route::apiResource('/v1/vehicles', VehicleController::class);
// Route::apiResource('/v1/maintenance-logs', MaintenanceLogController::class);
// Route::apiResource('/v1/vehicle-assignments', VehicleAssignmentController::class);

// --- Modul User & Manajemen Hak Akses ---
// Route::apiResource('/v1/clients', ClientController::class);
// Route::apiResource('/v1/users', UserController::class);
// Route::apiResource('/v1/roles', RoleController::class);
// Route::get('/v1/permissions', [PermissionController::class, 'index']);

// --- Utility Endpoints (Dropdown) ---
// Route::prefix('/v1/lists')->controller(ListController::class)->group(function () {
//     Route::get('/clients', 'clients');
//     Route::get('/warehouses', 'warehouses');
//     Route::get('/project-managers', 'projectManagers');
//     Route::get('/projects', 'projects');
//     Route::get('/materials', 'materials');
//     Route::get('/tools', 'tools');
//     Route::get('/users', 'users');
// });
// });
