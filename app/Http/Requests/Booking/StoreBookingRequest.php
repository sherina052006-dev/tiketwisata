<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('pelanggan') ?? false;
    }

    public function rules(): array
    {
        return [
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'visitor_name' => ['required', 'string', 'max:150'],
            'visitor_email' => ['required', 'email', 'max:150'],
            'visitor_phone' => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'visit_date.required' => 'Tanggal kunjungan wajib dipilih.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
            'quantity.required' => 'Jumlah tiket wajib diisi.',
            'quantity.min' => 'Jumlah tiket minimal 1.',
            'quantity.max' => 'Jumlah tiket maksimal 50 dalam satu transaksi.',
            'visitor_name.required' => 'Nama pengunjung wajib diisi.',
            'visitor_email.required' => 'Email pengunjung wajib diisi.',
            'visitor_email.email' => 'Format email pengunjung tidak valid.',
            'visitor_phone.required' => 'Nomor telepon pengunjung wajib diisi.',
            'visitor_phone.regex' => 'Format nomor telepon tidak valid.',
        ];
    }
}
