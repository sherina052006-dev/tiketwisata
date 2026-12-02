<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'slug');
        $admin = User::query()->where('email', 'admin@wisatakita.id')->first();

        $destinations = [
            [
                'category_id' => $categories['wisata-alam'] ?? 1,
                'manager_id' => $admin?->id,
                'name' => 'Taman Nasional Bromo Tengger Semeru',
                'slug' => 'taman-nasional-bromo-tengger-semeru',
                'location' => 'Probolinggo, Jawa Timur',
                'address' => 'Cemoro Lawang, Ngadisari, Kec. Sukapura, Kab. Probolinggo, Jawa Timur',
                'description' => "Nikmati panorama matahari terbit terbaik di Indonesia dari Penanjakan Bromo yang dikelilingi lautan pasir berbisik dan kaldera megah Gunung Bromo, Batok, serta Semeru di kejauhan.\n\nCocok untuk wisata keluarga, fotografer alam, hingga petualang yang ingin merasakan sejuknya udara pegunungan Tengger.",
                'facilities' => ['Area Parkir Luas', 'Pos Informasi & P3K', 'Mushola', 'Toilet Umum', 'Area Kuliner Hangat', 'Sewa Jaket & Jeep'],
                'ticket_price' => 54000,
                'daily_quota' => 350,
                'opening_hours' => '03:00 - 17:00 WIB',
                'image' => 'images/destinations/bromo.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['pantai-bahari'] ?? 2,
                'manager_id' => $admin?->id,
                'name' => 'Pantai Kelingking Nusa Penida',
                'slug' => 'pantai-kelingking-nusa-penida',
                'location' => 'Klungkung, Bali',
                'address' => 'Desa Bunga Mekar, Kec. Nusa Penida, Kab. Klungkung, Bali',
                'description' => "Ikon wisata bahari Bali dengan tebing kapur dramatis berbentuk unik yang menghadap langsung ke samudra biru jernih dan hamparan pasir putih tersembunyi.\n\nPengunjung dapat menikmati spot foto tebing terbaik, angin laut tropis, dan pemandangan matahari terbenam yang memukau.",
                'facilities' => ['Area Parkir', 'Spot Foto Tebing', 'Warung & Kafe', 'Toilet & Bilas', 'Pos Penjaga Pantai'],
                'ticket_price' => 35000,
                'daily_quota' => 300,
                'opening_hours' => '06:00 - 18:30 WITA',
                'image' => 'images/destinations/nusa-penida.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['budaya-sejarah'] ?? 3,
                'manager_id' => $admin?->id,
                'name' => 'Kompleks Candi Prambanan',
                'slug' => 'kompleks-candi-prambanan',
                'location' => 'Sleman, DI Yogyakarta',
                'address' => 'Jl. Raya Solo - Yogyakarta No.16, Kranggan, Bokoharjo, Prambanan, Sleman',
                'description' => "Situs Warisan Dunia UNESCO yang merupakan kompleks candi Hindu termegah di Indonesia dari abad ke-9 dengan arsitektur batu menjulang setinggi 47 meter.\n\nDilengkapi taman arkeologi yang rapi, museum sejarah, dan pertunjukan seni budaya di pelataran candi.",
                'facilities' => ['Parkir Bus & Mobil', 'Museum Prambanan', 'Pemandu Wisata', 'Kereta Wisata Mini', 'Mushola', 'Sentra Souvenir'],
                'ticket_price' => 50000,
                'daily_quota' => 500,
                'opening_hours' => '06:30 - 17:00 WIB',
                'image' => 'images/destinations/prambanan.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['wisata-alam'] ?? 1,
                'manager_id' => $admin?->id,
                'name' => 'Kawah Putih Ciwidey',
                'slug' => 'kawah-putih-ciwidey',
                'location' => 'Bandung, Jawa Barat',
                'address' => 'Jl. Raya Soreang - Ciwidey Km 25, Sugihmukti, Kec. Pasirjambu, Kab. Bandung',
                'description' => "Danau kawah vulkanik dengan air berwarna biru kehijauan susu yang dapat berubah warna sesuai kadar belerang dan cuaca, dikelilingi hutan pegunungan berkabut nan eksotis.\n\nDestinasi favorit untuk berfoto estetik, jalan santai di dermaga kayu, dan menikmati udara sejuk Bandung Selatan.",
                'facilities' => ['Shuttle Ontang-Anting', 'Dermaga Kayu', 'Mushola', 'Toilet Bersih', 'Food Court', 'Toko Oleh-oleh'],
                'ticket_price' => 45000,
                'daily_quota' => 280,
                'opening_hours' => '07:00 - 17:00 WIB',
                'image' => 'images/destinations/kawah-putih.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['taman-rekreasi'] ?? 4,
                'manager_id' => $admin?->id,
                'name' => 'Taman Rekreasi Batu Wonderland',
                'slug' => 'taman-rekreasi-batu-wonderland',
                'location' => 'Batu, Jawa Timur',
                'address' => 'Jl. Oro-Oro Ombo No.9, Temas, Kec. Batu, Kota Batu, Jawa Timur',
                'description' => "Taman rekreasi keluarga modern di dataran tinggi Kota Batu dengan puluhan wahana permainan seru, bianglala panorama pegunungan, dan taman bunga warna-warni.\n\nTiket sudah mencakup akses ke seluruh zona taman tematik dan pertunjukan keluarga.",
                'facilities' => ['Wahana Keluarga', 'Bianglala Panorama', 'Restoran Keluarga', 'Ruang Laktasi', 'Kursi Roda Gratis', 'Mushola'],
                'ticket_price' => 85000,
                'daily_quota' => 400,
                'opening_hours' => '08:30 - 17:30 WIB',
                'image' => 'images/destinations/jatim-park.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['wisata-edukasi'] ?? 5,
                'manager_id' => $admin?->id,
                'name' => 'Kebun Raya & Konservasi Bogor',
                'slug' => 'kebun-raya-konservasi-bogor',
                'location' => 'Bogor, Jawa Barat',
                'address' => 'Jl. Ir. H. Juanda No.13, Paledang, Kec. Bogor Tengah, Kota Bogor',
                'description' => "Taman botani tertua di Asia Tenggara dengan ribuan koleksi flora langka Nusantara, danau teratai raksasa, rumah kaca anggrek, serta jalur sepeda ramah keluarga.\n\nPilihan ideal untuk wisata edukasi sekolah, piknik keluarga, dan olahraga pagi di tengah kota hijau.",
                'facilities' => ['Rumah Kaca Anggrek', 'Sewa Sepeda Listrik', 'Shuttle Keliling', 'Museum Zoologi', 'Kafe Taman', 'Area Piknik'],
                'ticket_price' => 25000,
                'daily_quota' => 600,
                'opening_hours' => '07:00 - 16:30 WIB',
                'image' => 'images/destinations/kebun-raya.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($destinations as $item) {
            Destination::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
