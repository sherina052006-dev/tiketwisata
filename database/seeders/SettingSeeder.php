<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            [
                'key' => 'site_name',
                'value' => 'WisataKita',
                'group' => 'general',
                'label' => 'Nama Website',
                'type' => 'text',
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Platform Pemesanan Tiket Wisata Indonesia',
                'group' => 'general',
                'label' => 'Tagline Website',
                'type' => 'text',
            ],
            [
                'key' => 'contact_email',
                'value' => 'halo@wisatakita.id',
                'group' => 'contact',
                'label' => 'Email Kontak',
                'type' => 'text',
            ],
            [
                'key' => 'contact_phone',
                'value' => '(0274) 555-0192',
                'group' => 'contact',
                'label' => 'Telepon Layanan',
                'type' => 'text',
            ],
            [
                'key' => 'contact_whatsapp',
                'value' => '0812-3456-7890',
                'group' => 'contact',
                'label' => 'WhatsApp Bantuan',
                'type' => 'text',
            ],
            [
                'key' => 'contact_address',
                'value' => 'Jl. Malioboro No. 88, Yogyakarta 55271',
                'group' => 'contact',
                'label' => 'Alamat Kantor',
                'type' => 'textarea',
            ],
            [
                'key' => 'payment_bank_accounts',
                'value' => json_encode([
                    [
                        'bank_name' => 'Bank BCA',
                        'account_number' => '8470123456',
                        'account_holder' => 'PT WisataKita Nusantara',
                        'is_active' => true,
                    ],
                    [
                        'bank_name' => 'Bank Mandiri',
                        'account_number' => '1370009876543',
                        'account_holder' => 'PT WisataKita Nusantara',
                        'is_active' => true,
                    ],
                    [
                        'bank_name' => 'Bank BRI',
                        'account_number' => '002901004567502',
                        'account_holder' => 'PT WisataKita Nusantara',
                        'is_active' => true,
                    ],
                ], JSON_UNESCAPED_UNICODE),
                'group' => 'payment',
                'label' => 'Daftar Rekening Pembayaran',
                'type' => 'json',
            ],
            [
                'key' => 'payment_instructions',
                'value' => "1. Lakukan transfer tepat sesuai Total Pembayaran ke salah satu rekening resmi WisataKita.\n2. Simpan bukti transfer (foto struk ATM atau screenshot m-banking/internet banking).\n3. Unggah bukti transfer pada formulir di halaman ini.\n4. Tim admin akan memverifikasi pembayaran Anda maksimal 1x24 jam.\n5. Setelah disetujui, tiket digital beserta kode tiket resmi dapat langsung diunduh dalam format PDF.",
                'group' => 'payment',
                'label' => 'Instruksi Pembayaran Manual',
                'type' => 'textarea',
            ],
            [
                'key' => 'ticket_terms',
                'value' => "1. Tiket hanya berlaku pada tanggal kunjungan yang tertera.\n2. Tunjukkan Kode Tiket pada tiket digital (layar ponsel atau cetak PDF) kepada petugas di pintu masuk.\n3. Satu tiket hanya dapat divalidasi satu kali dan tidak dapat digunakan ulang.",
                'group' => 'general',
                'label' => 'Syarat & Ketentuan Tiket',
                'type' => 'textarea',
            ],
        ];

        foreach ($defaults as $item) {
            Setting::query()->firstOrCreate(
                ['key' => $item['key']],
                $item
            );
        }

        Setting::clearCache();
    }
}
