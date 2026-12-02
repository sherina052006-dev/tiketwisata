<?php

namespace App\Http\Requests\Ticket;

use Illuminate\Foundation\Http\FormRequest;

class ValidateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('petugas') ?? false;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:150'],
            'mode' => ['nullable', 'in:check,validate'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode tiket atau hasil scan QR wajib diisi.',
        ];
    }
}
