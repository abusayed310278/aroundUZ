<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CtaSectionSetting;
use App\Models\CtaSectionIndicator;

class CtaSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create CTA Section Setting
        CtaSectionSetting::create([
            'title' => 'Ready to Explore Uzbekistan?',
            'subtitle' => 'Connect with local experts who know the hidden gems and authentic experiences that make Uzbekistan unforgettable.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Create Trust Indicators
        $indicators = [
            [
                'icon' => 'fa-shield-check',
                'text' => 'Verified Guides',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'icon' => 'fa-lock',
                'text' => 'Secure Booking',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'icon' => 'fa-headset',
                'text' => '24/7 Support',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($indicators as $indicator) {
            CtaSectionIndicator::create($indicator);
        }
    }
}
