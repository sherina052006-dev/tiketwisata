<?php

namespace App\Http\Requests\Province;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProvinceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        $provinceId = $this->route('province')?->id;

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('provinces', 'name')->ignore($provinceId)],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama provinsi wajib diisi.',
            'name.unique' => 'Nama provinsi sudah terdaftar.',
        ];
    }
}
