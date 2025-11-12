<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Platform;

class PlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Platform::create([
            'name' => 'Shopee Malaysia',
            'website_url' => 'https://shopee.com.my',
        ]);

        Platform::create([
            'name' => 'Lazada Malaysia',
            'website_url' => 'https://www.lazada.com.my',
        ]);
    }
}
