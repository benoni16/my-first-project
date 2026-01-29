<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function rules()
{
    return [
        'name' => [
            'required',
            'string',
            'max:150',
            Rule::unique('employees', 'name')->ignore($this->route('employee'))
        ],
    ];
}
}