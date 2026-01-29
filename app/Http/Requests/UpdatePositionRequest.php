<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePositionRequest extends FormRequest
{
    public function rules()
{
    return [
        'name' => [
            'required',
            'string',
            'max:150',
            Rule::unique('positions', 'name')->ignore($this->route('position'))
        ],
    ];
}
}