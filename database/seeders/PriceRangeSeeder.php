<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PriceRange;

class PriceRangeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $priceRanges = [
            [
                'country_id' => 1, // Uzbekistan (UZS)
                'min_price' => 0,
                'max_price' => 500000,
                'label' => '0 - 500k UZS',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'country_id' => 1, // Uzbekistan (UZS)
                'min_price' => 500000,
                'max_price' => 1000000,
                'label' => '500k - 1M UZS',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'country_id' => 1, // Uzbekistan (UZS)
                'min_price' => 1000000,
                'max_price' => 2000000,
                'label' => '1M - 2M UZS',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'country_id' => 1, // Uzbekistan (UZS)
                'min_price' => 2000000,
                'max_price' => null, // null = "and above"
                'label' => '2M+ UZS',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($priceRanges as $range) {
            PriceRange::create($range);
        }
    }
}
