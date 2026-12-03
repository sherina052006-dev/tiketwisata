<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SettingSeeder::class,
            CategorySeeder::class,
            ProvinceSeeder::class,
        ]);

        $demoUsers = [
            [
                'name' => 'Administrator WisataKita',
                'email' => 'admin@wisatakita.id',
                'phone' => '08111000222',
                'address' => 'Kantor Pusat WisataKita, Yogyakarta',
                'password' => 'WisataKita@123',
                'role' => 'admin',
            ],
            [
                'name' => 'Budi Santoso (Pengelola)',
                'email' => 'pengelola@wisatakita.id',
                'phone' => '081233444555',
                'address' => 'Bandung, Jawa Barat',
                'password' => 'WisataKita@123',
                'role' => 'pengelola',
            ],
            [
                'name' => 'Andi Pratama (Petugas)',
                'email' => 'petugas@wisatakita.id',
                'phone' => '081344555666',
                'address' => 'Loket Utama WisataKita',
                'password' => 'WisataKita@123',
                'role' => 'petugas',
            ],
            [
                'name' => 'Rina Kartika (Pelanggan)',
                'email' => 'pelanggan@wisatakita.id',
                'phone' => '081566777888',
                'address' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'password' => 'WisataKita@123',
                'role' => 'pelanggan',
            ],
        ];

        foreach ($demoUsers as $item) {
            $role = $item['role'];
            unset($item['role']);

            $user = User::query()->updateOrCreate(
                ['email' => $item['email']],
                array_merge($item, [
                    'email_verified_at' => now(),
                    'is_active' => true,
                ])
            );
            $user->syncRoles([$role]);
        }

        $this->call(DestinationSeeder::class);

        // Seed 1 paid sample booking for today + ticket for testing/demo if no bookings exist yet
        if (Booking::query()->count() === 0) {
            $pelanggan = User::query()->where('email', 'pelanggan@wisatakita.id')->first();
            $admin = User::query()->where('email', 'admin@wisatakita.id')->first();
            $bromo = Destination::query()->where('slug', 'taman-nasional-bromo-tengger-semeru')->first();
            $prambanan = Destination::query()->where('slug', 'kompleks-candi-prambanan')->first();

            if ($pelanggan && $admin && $bromo) {
                $paidBooking = Booking::create([
                    'booking_code' => 'WK-DEMO-PAID01',
                    'user_id' => $pelanggan->id,
                    'destination_id' => $bromo->id,
                    'visit_date' => now()->toDateString(),
                    'quantity' => 2,
                    'unit_price' => $bromo->ticket_price,
                    'total_amount' => $bromo->ticket_price * 2,
                    'visitor_name' => $pelanggan->name,
                    'visitor_email' => $pelanggan->email,
                    'visitor_phone' => $pelanggan->phone ?? '081566777888',
                    'status' => Booking::STATUS_PAID,
                ]);

                Payment::create([
                    'booking_id' => $paidBooking->id,
                    'payment_code' => 'PAY-DEMO-0001',
                    'bank_name' => 'Bank BCA',
                    'account_number' => '8470123456',
                    'account_holder' => 'PT WisataKita Nusantara',
                    'sender_name' => 'Rina Kartika',
                    'sender_bank' => 'BCA',
                    'amount' => $paidBooking->total_amount,
                    'status' => Payment::STATUS_APPROVED,
                    'uploaded_at' => now()->subHours(3),
                    'verified_at' => now()->subHours(2),
                    'verified_by' => $admin->id,
                ]);

                Ticket::create([
                    'booking_id' => $paidBooking->id,
                    'ticket_code' => 'TKT-WK-DEMO2026',
                    'validation_token' => bin2hex(random_bytes(32)),
                    'visit_date' => now()->toDateString(),
                    'quantity' => 2,
                    'status' => Ticket::STATUS_ACTIVE,
                    'issued_at' => now()->subHours(2),
                ]);
            }

            if ($pelanggan && $prambanan) {
                $pendingBooking = Booking::create([
                    'booking_code' => 'WK-DEMO-PEND02',
                    'user_id' => $pelanggan->id,
                    'destination_id' => $prambanan->id,
                    'visit_date' => now()->addDays(2)->toDateString(),
                    'quantity' => 3,
                    'unit_price' => $prambanan->ticket_price,
                    'total_amount' => $prambanan->ticket_price * 3,
                    'visitor_name' => $pelanggan->name,
                    'visitor_email' => $pelanggan->email,
                    'visitor_phone' => $pelanggan->phone ?? '081566777888',
                    'status' => Booking::STATUS_PENDING_PAYMENT,
                ]);

                Payment::create([
                    'booking_id' => $pendingBooking->id,
                    'payment_code' => 'PAY-DEMO-0002',
                    'bank_name' => 'Bank BCA',
                    'account_number' => '8470123456',
                    'account_holder' => 'PT WisataKita Nusantara',
                    'amount' => $pendingBooking->total_amount,
                    'status' => Payment::STATUS_PENDING_PAYMENT,
                ]);
            }
        }
    }
}
