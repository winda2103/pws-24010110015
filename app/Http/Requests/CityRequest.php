<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Mengambil ID City dari parameter route.
        // Nilainya berupa string, bukan objek City.
        $cityId = $this->route('city');

        return [
            'province_id' => [
                $this->isMethod('post') ? 'required' : 'sometimes',
                'integer',
                'exists:provinces,id',
            ],

            'code' => [
                $this->isMethod('post') ? 'required' : 'sometimes',
                'string',
                'max:10',
                'unique:cities,code,' . $cityId,
            ],

            'name' => [
                $this->isMethod('post') ? 'required' : 'sometimes',
                'string',
                'max:100',
            ],
        ];
    }
}
