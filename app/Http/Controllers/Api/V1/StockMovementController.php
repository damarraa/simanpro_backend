<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockMovementRequest;
use App\Http\Resources\StockMovementResource;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 15);

        $query = StockMovement::with([
            'material:id,name,sku,unit',
            'warehouse:id,warehouse_name as name',
            'user:id,name',
            'supplier:id,name'
        ]);

        if ($search) {
            $query->whereHas('material', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            })->orWhere('remarks', 'like', "%{$search}%");
        }

        $movements = $query->latest()->paginate($perPage);

        return response()->json([
            'data' => StockMovementResource::collection($movements),
            'meta' => [
                'current_page' => $movements->currentPage(),
                'from' => $movements->firstItem(),
                'last_page' => $movements->lastPage(),
                'per_page' => $movements->perPage(),
                'to' => $movements->lastItem(),
                'total' => $movements->total(),
            ],
            'links' => [
                'first' => $movements->url(1),
                'last' => $movements->url($movements->lastPage()),
                'prev' => $movements->previousPageUrl(),
                'next' => $movements->nextPageUrl(),
            ]
        ]);
    }

    // public function index()
    // {
    //     $movements = StockMovement::with(['material', 'warehouse', 'user', 'supplier'])->latest()->paginate();
    //     return StockMovementResource::collection($movements);
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStockMovementRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['user_id'] = auth()->id();

        $movement = StockMovement::create($validatedData);

        return new StockMovementResource($movement);
    }
}
