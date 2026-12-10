<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $districtId = $this->route('district');

        return [
            'city_id' => [
                $this->isMethod('post') ? 'required' : 'sometimes',
                'integer',
                'exists:cities,id',
            ],
            'code' => [
                $this->isMethod('post') ? 'required' : 'sometimes',
                'string',
                'max:10',
                'unique:districts,code,' . $districtId,
            ],
            'name' => [
                $this->isMethod('post') ? 'required' : 'sometimes',
                'string',
                'max:100',
            ],
        ];
    }
}