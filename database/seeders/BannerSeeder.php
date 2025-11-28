<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Featured Event 1',
                'image' => 'assets/img/47-min-3502-2024-06-27.webp',
                'order' => 1,
            ],
            [
                'title' => 'Featured Event 2',
                'image' => 'assets/img/1534-x-550-2028-2025-08-12.webp',
                'order' => 2,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create([
                'title' => $banner['title'],
                'image' => $banner['image'],
                'link' => null,
                'order' => $banner['order'],
                'is_active' => true,
            ]);
        }
    }
}
