<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package; 

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // pastikan kita pakai model dari App\Models, bukan Database\Seeders
        Package::truncate();

        Package::create([
            'name'              => 'Nexa Starter',
            'slug'              => 'nexa-starter',
            'tier'              => 'starter',
            'price_monthly'     => 350000,
            'short_description' => 'Cocok untuk UMKM dan kreator pemula yang butuh konten rutin.',
            'features'          => [
                '8 feed desain/bulan',
                '4 reels/tiktok pendek',
                '1 revisi per konten',
                'Basic content planning',
            ],
            'usage_projects'    => 1,
            'usage_assets_mb'   => 500,
            'is_recommended'    => false,
        ]);

        Package::create([
            'name'              => 'Nexa Growth',
            'slug'              => 'nexa-growth',
            'tier'              => 'growth',
            'price_monthly'     => 750000,
            'short_description' => 'Untuk brand yang ingin scale up dengan konten konsisten.',
            'features'          => [
                '12 feed desain/bulan',
                '8 reels/tiktok',
                '2 revisi per konten',
                'Content calendar 1 bulan',
                'Priority support via WhatsApp',
            ],
            'usage_projects'    => 3,
            'usage_assets_mb'   => 1500,
            'is_recommended'    => true,
        ]);

        Package::create([
            'name'              => 'Nexa Pro',
            'slug'              => 'nexa-pro',
            'tier'              => 'pro',
            'price_monthly'     => 1500000,
            'short_description' => 'Untuk brand serius & agency kecil yang butuh creative partner.',
            'features'          => [
                '20+ konten mix (feed + reels)',
                'Dedicated creative lead',
                '3 revisi per konten',
                'Monthly performance review',
                'Free micro-training untuk tim internal',
            ],
            'usage_projects'    => 5,
            'usage_assets_mb'   => 3000,
            'is_recommended'    => false,
        ]);
    }
}
