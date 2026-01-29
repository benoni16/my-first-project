<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRecordRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'date_start'    => 'required|date',
            'date_end'      => 'nullable|date|after_or_equal:date_start',
            'employee_id'   => 'required|exists:employees,id',
            'position_id'   => 'required|exists:positions,id',
            'department_id' => 'required|exists:departments,id',
            'salary'        => 'required|numeric|min:0',
        ];
    }
}