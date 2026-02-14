<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubWorkRequest;
use App\Http\Resources\SubWorkResource;
use App\Models\SubWork;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SubWorkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Work $work)
    {
        return SubWorkResource::collection($work->subWorks()->orderBy('name')->get());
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
    public function store(StoreSubWorkRequest $request, Work $work)
    {
        $subWork = $work->subWorks()->create($request->validated());
        return (new SubWorkResource($subWork))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(SubWork $subWork)
    {
        $subWork->load('work.workType');
        return new SubWorkResource($subWork);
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
