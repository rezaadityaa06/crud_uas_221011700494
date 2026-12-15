<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // akun admin
        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'AdminReza',
            'password' => Hash::make('admin123'),
        ]);

        // kalau data campaign sudah ada, tidak perlu isi lagi
        if (Campaign::count() > 0) {
            return;
        }

        $data = [
            ['CMP-001', 'Kopi Kenangan Senja', 'Instagram', 30, 7500000],
            ['CMP-002', 'Sepatu Lari AeroFit', 'TikTok', 14, 4200000],
            ['CMP-003', 'Skincare GlowUp', 'YouTube', 45, 15000000],
            ['CMP-004', 'Laptop ProBook 14', 'Google Ads', 60, 22500000],
            ['CMP-005', 'Mie Pedas Nendang', 'Facebook', 21, 3500000],
            ['CMP-006', 'Aplikasi BelajarYuk', 'Google Ads', 90, 18000000],
            ['CMP-007', 'Motor Listrik Volta', 'YouTube', 30, 27000000],
            ['CMP-008', 'Promo Akhir Tahun Fashion', 'Shopee Ads', 10, 2500000],
        ];

        foreach ($data as $d) {
            // copy gambar contoh ke storage
            $file = 'campaigns/' . strtolower($d[0]) . '.png';
            Storage::disk('public')->put($file, file_get_contents(database_path('seeders/images/' . strtolower($d[0]) . '.png')));

            Campaign::create([
                'id_campaign' => $d[0],
                'gambar'      => $file,
                'nama_produk' => $d[1],
                'platform'    => $d[2],
                'durasi'      => $d[3],
                'biaya'       => $d[4],
            ]);
        }
    }
}
