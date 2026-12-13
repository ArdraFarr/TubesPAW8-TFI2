<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title' => 'Tiket Masuk Reguler Weekday',
                'type' => 'ticket',
                'description' => 'Tiket masuk kawasan wisata The Forest Island Purwokerto pada hari Senin - Jumat (di luar hari libur nasional). Sudah termasuk akses taman bunga, spot foto hutan pinus, dan area bersantai.',
                'badge_text' => 'Weekday',
                'original_price' => 25000,
                'promo_price' => null,
                'discount_percent' => null,
                'quota' => null,
                'valid_from' => now()->toDateString(),
                'valid_until' => null,
                'image' => null,
                'is_active' => true,
            ],
            [
                'title' => 'Tiket Masuk Weekend & Hari Libur',
                'type' => 'ticket',
                'description' => 'Tiket masuk kawasan wisata The Forest Island Purwokerto untuk akhir pekan (Sabtu - Minggu) dan tanggal merah. Nikmati suasana sejuk kaki Gunung Slamet bersama keluarga.',
                'badge_text' => 'Weekend',
                'original_price' => 35000,
                'promo_price' => null,
                'discount_percent' => null,
                'quota' => null,
                'valid_from' => now()->toDateString(),
                'valid_until' => null,
                'image' => null,
                'is_active' => true,
            ],
            [
                'title' => 'Promo Paket Keluarga Hemat (4 Orang)',
                'type' => 'promo',
                'description' => 'Paket bundling tiket masuk untuk 4 orang + gratis 2 akses wahana pilihan dan voucher minuman hangat di area kafe hutan.',
                'badge_text' => 'Terlaris',
                'original_price' => 140000,
                'promo_price' => 98000,
                'discount_percent' => 30,
                'quota' => 100,
                'valid_from' => now()->toDateString(),
                'valid_until' => now()->addMonths(2)->toDateString(),
                'image' => null,
                'is_active' => true,
            ],
            [
                'title' => 'Promo Pelajar & Mahasiswa Purwokerto',
                'type' => 'promo',
                'description' => 'Tunjukkan kartu pelajar atau KTM aktif di loket masuk untuk mendapatkan potongan harga khusus kunjungan weekday.',
                'badge_text' => 'Khusus Pelajar',
                'original_price' => 25000,
                'promo_price' => 17500,
                'discount_percent' => 30,
                'quota' => 200,
                'valid_from' => now()->toDateString(),
                'valid_until' => now()->addMonth()->toDateString(),
                'image' => null,
                'is_active' => true,
            ],
            [
                'title' => 'Promo Rombongan Gathering & Outing',
                'type' => 'promo',
                'description' => 'Harga spesial untuk rombongan minimal 20 orang lengkap dengan area berkumpul teduh dan pendampingan koordinator lapangan.',
                'badge_text' => 'Grup & Komunitas',
                'original_price' => 500000,
                'promo_price' => 400000,
                'discount_percent' => 20,
                'quota' => 50,
                'valid_from' => now()->toDateString(),
                'valid_until' => now()->addMonths(3)->toDateString(),
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Promo::updateOrCreate(
                ['slug' => Promo::generateUniqueSlug($item['title'])],
                $item
            );
        }
    }
}