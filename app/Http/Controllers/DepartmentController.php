<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Http\Requests\StoreDepartmentRequest;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateDepartmentRequest;


class DepartmentController extends Controller
{
    public function index()
    {
         return response()->json(Department::all());
    }

    public function store(StoreDepartmentRequest $request)
    {
        $department = Department::create($request->validated());

        return response()->json($department, 201);
    }

    public function show(Department $department)
    {
        return $department->load('employees');
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());
        
        return response()->json($department);
    }

    public function destroy(Department $department)
    {
        $department->delete();
        
        return response()->noContent();
    }
}
