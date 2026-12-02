<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class UploadPaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('pelanggan') ?? false;
    }

    public function rules(): array
    {
        return [
            'bank_account_index' => ['required', 'integer', 'min:0'],
            'sender_name' => ['required', 'string', 'max:150'],
            'sender_bank' => ['required', 'string', 'max:100'],
            'proof' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'bank_account_index.required' => 'Pilih rekening tujuan transfer.',
            'sender_name.required' => 'Nama pengirim pada rekening wajib diisi.',
            'sender_bank.required' => 'Nama bank pengirim wajib diisi.',
            'proof.required' => 'Bukti pembayaran wajib diunggah.',
            'proof.image' => 'File bukti pembayaran harus berupa gambar.',
            'proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
            'proof.max' => 'Ukuran file bukti pembayaran maksimal 2 MB.',
        ];
    }
}
