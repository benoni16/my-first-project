<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends FormRequest

{
    public function rules()
{
    return [
        'name' => [
            'required',
            'string',
            'max:150',
            Rule::unique('departments', 'name')->ignore($this->route('department'))
        ],
    ];
}
}