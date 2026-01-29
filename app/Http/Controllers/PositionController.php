<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Service\PositionService;
use Illuminate\Http\Request;
use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;


class PositionController extends Controller
{
    protected PositionService $service;

    public function __construct(PositionService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json(Position::all());
    }

    public function store(StorePositionRequest $request)
    {
        $position = $this->service->create($request->validated());
        return response()->json($position, 201);
    }

    public function show(Position $position)
    {
        return $position;
    }

    public function update(UpdatePositionRequest $request, Position $position)
    {
        $position->update($request->validated());
           
        return $position;
    }

   public function destroy(Position $position)
    {
        if ($position->serviceRecords()->exists()) {
            return response()->json([
                'error' => 'Cannot delete. Position is still used in service records.'
            ], 409);
        }

        $position->delete();

        return response()->noContent();
    }
}
