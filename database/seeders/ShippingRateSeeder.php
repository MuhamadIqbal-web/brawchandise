<?php

namespace Database\Seeders;

use App\Models\ShippingRate;
use Illuminate\Database\Seeder;

class ShippingRateSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            'Kota Malang' => 10000,
            'Kabupaten Malang' => 15000,
            'Kota Batu' => 15000,
            'Surabaya' => 20000,
            'Sidoarjo' => 20000,
            'Jakarta' => 25000,
            'Bandung' => 25000,
            'Semarang' => 25000,
            'Yogyakarta' => 25000,
            'Denpasar' => 30000,
            'Medan' => 40000,
            'Makassar' => 40000,
        ];

        foreach ($rates as $city => $cost) {
            ShippingRate::updateOrCreate(['city' => $city], ['cost' => $cost, 'is_active' => true]);
        }
    }
}