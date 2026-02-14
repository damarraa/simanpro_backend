<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePayrollRequest;
use App\Http\Requests\UpdatePayrollRequest;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payrolls = Payroll::with('user:id,name,email')
            ->latest()
            ->paginate(10);

        return response()->json($payrolls);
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
    public function store(StorePayrollRequest $request)
    {
        $validatedData = $request->validated();

        $baseSalary = $validatedData['base_salary'];
        $allowance = $validatedData['total_allowance'] ?? 0;
        $deduction = $validatedData['total_deduction'] ?? 0;

        $netSalary = $baseSalary + $allowance - $deduction;

        $payroll = Payroll::create(array_merge($validatedData, [
            'net_salary' => $netSalary
        ]));

        return response()->json([
            'message' => 'Payroll berhasil ditambahkan.',
            'data' => $payroll
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $payroll = Payroll::with('user')->findOrFail($id);
        return response()->json($payroll);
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
    public function update(UpdatePayrollRequest $request, string $id)
    {
        $payroll = Payroll::findOrFail($id);

        $validatedData = $request->validated();

        if ($request->hasAny(['base_salary', 'total_allowance', 'total_deduction'])) {
            $base = $request->input('base_salary', $payroll->base_salary);
            $allowance = $request->input('total_allowance', $payroll->total_allowance);
            $deduction = $request->input('total_deduction', $payroll->total_deduction);
            $validatedData['net_salary'] = $base + $allowance - $deduction;
        }

        $payroll->update($validatedData);

        return response()->json([
            'message' => 'Payroll berhasil diperbarui.',
            'data' => $payroll
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $payroll = Payroll::findOrFail($id)->delete();
        return response()->json(['message' => 'Payroll berhasil dihapus.']);
    }
}
