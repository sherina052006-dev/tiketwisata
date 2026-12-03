<?php

namespace App\Http\Requests\Destination;

use Illuminate\Foundation\Http\FormRequest;

class StoreDestinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'pengelola']) ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'province_id' => ['required', 'exists:provinces,id'],
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'min:20'],
            'facilities_text' => ['nullable', 'string', 'max:1000'],
            'ticket_price' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'daily_quota' => ['required', 'integer', 'min:1', 'max:100000'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'gallery.*' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wisata wajib dipilih.',
            'province_id.required' => 'Provinsi wajib dipilih sebelum menyimpan destinasi.',
            'province_id.exists' => 'Provinsi yang dipilih tidak valid.',
            'name.required' => 'Nama destinasi wajib diisi.',
            'location.required' => 'Lokasi / kota destinasi wajib diisi.',
            'description.required' => 'Deskripsi destinasi wajib diisi.',
            'description.min' => 'Deskripsi minimal 20 karakter.',
            'ticket_price.required' => 'Harga tiket wajib diisi.',
            'ticket_price.min' => 'Harga tiket minimal Rp 1.000.',
            'daily_quota.required' => 'Kuota harian wajib diisi.',
            'daily_quota.min' => 'Kuota harian minimal 1 pengunjung.',
            'image.image' => 'Foto utama harus berupa gambar.',
            'image.max' => 'Ukuran foto utama maksimal 3 MB.',
        ];
    }
}
