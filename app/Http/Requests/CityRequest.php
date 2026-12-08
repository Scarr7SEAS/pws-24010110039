<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $wajib = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'province_id' => [
                $wajib,
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $wajib,
                'string',
                'max:10',
                Rule::unique('cities')->ignore($this->route('city')),
            ],
            'name' => [$wajib, 'string', 'max:100'],
        ];
    }
}
