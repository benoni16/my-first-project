<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use App\Http\Requests\StoreServiceRecordRequest;
use App\Http\Requests\UpdateServiceRecordRequest;
use Illuminate\Http\Request;


class ServiceRecordController extends Controller
{
 
    public function index()
    {
     return ServiceRecord::with(['employee', 'position', 'department'])->get();
    }

    public function store(StoreServiceRecordRequest $request)
    {
        $service_record = ServiceRecord::create($request->validated());
        return response()->json($service_record, 201);
    }
        public function show(ServiceRecord $service_record)
    {
        return $service_record->load(['employee', 'position', 'department']);
    }

    public function update(UpdateServiceRecordRequest $request, ServiceRecord $service_record)
    {
        $service_record->update($request->validated());
       
        return response()->json(
            $service_record->fresh()->load(['employee','position','department']),
            200
        );
    }

    public function destroy(ServiceRecord $service_record)
    {
        $service_record->delete();
        return response()->noContent();
    }
}
