<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryStockResource;
use App\Models\InventoryStock;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class InventoryStockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Warehouse $warehouse)
    {
        $stocks = $warehouse->inventoryStocks()->with('material')->paginate();
        return InventoryStockResource::collection($stocks);
    }
    
    /**
     * Helper untuk menampilkan stok.
     */
    public function checkStock(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'material_id'  => 'required|exists:materials,id',
        ]);

        $stock = InventoryStock::with('material:id,unit')
            ->where('warehouse_id', $validated['warehouse_id'])
            ->where('material_id', $validated['material_id'])
            ->first();

        return response()->json([
            'current_stock' => $stock ? (float) $stock->current_stock : 0,
            'unit'          => $stock ? $stock->material->unit : '-',
            'exists'        => $stock ? true : false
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
