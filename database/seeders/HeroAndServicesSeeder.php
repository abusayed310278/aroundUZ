<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSetting;
use App\Models\ServiceType;

class HeroAndServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Hero Settings
        HeroSetting::create([
            'title' => 'Explore the Heart of the Silk Road',
            'subtitle' => 'Discover the wonders of Uzbekistan with our verified local guides and professional travel agencies',
            'background_image' => 'back.png',
            'is_active' => 1,
        ]);

        // Seed Service Types
        $services = [
            [
                'name' => 'All Services',
                'slug' => 'all-services',
                'value' => '',
                'icon' => 'fa-globe',
                'color' => '#6B7280',
                'bg_color' => '#F9FAFB',
                'description' => 'Browse everything',
                'order_no' => 1,
                'is_active' => 1,
            ],
            [
                'name' => 'Local Guides',
                'slug' => 'local-guides',
                'value' => 'guides',
                'icon' => 'fa-user-tie',
                'color' => '#87CEEB',
                'bg_color' => '#EBF8FF',
                'description' => 'Personal tour guides',
                'order_no' => 2,
                'is_active' => 1,
            ],
            [
                'name' => 'Travel Agencies',
                'slug' => 'travel-agencies',
                'value' => 'agencies',
                'icon' => 'fa-building',
                'color' => '#9333EA',
                'bg_color' => '#FAF5FF',
                'description' => 'Full service packages',
                'order_no' => 3,
                'is_active' => 1,
            ],
        ];

        foreach ($services as $service) {
            ServiceType::create($service);
        }
    }
}
