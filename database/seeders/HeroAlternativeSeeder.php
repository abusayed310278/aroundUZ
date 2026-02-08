<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroAlternativeSetting;
use App\Models\HeroAlternativesImage;
use App\Models\HeroAlternativesFeature;
use App\Models\HeroAlternativesTrustBadge;

class HeroAlternativeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Hero Alternative Setting
        $heroSetting = HeroAlternativeSetting::create([
            'title' => 'Discover Uzbekistan with <span class="text-skyblue">Local Experts</span>',
            'subtitle' => 'Connect with certified tour guides and travel agencies across Uzbekistan. From Samarkand\'s ancient wonders to Bukhara\'s historic charm.',
            'badge_text' => 'Trusted by {users_count}+ Travelers', // {users_count} will be replaced with actual count
            'rotation_speed' => 5000, // 5 seconds
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Create Images (3 images for rotation)
        $images = [
            [
                'image_path' => 'hero/uzbekistan-1.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'image_path' => 'hero/uzbekistan-2.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'image_path' => 'hero/uzbekistan-3.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($images as $image) {
            HeroAlternativesImage::create([
                'hero_alternative_setting_id' => $heroSetting->id,
                'image_path' => $image['image_path'],
                'sort_order' => $image['sort_order'],
                'is_active' => $image['is_active'],
            ]);
        }

        // Create Features (4 features)
        $features = [
            [
                'title' => 'Verified Guides',
                'subtitle' => '{guides_count}+ certified experts', // {guides_count} replaced with actual count
                'icon' => 'fa-certificate',
                'color' => 'skyblue',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Secure Booking',
                'subtitle' => '100% protected payments',
                'icon' => 'fa-shield-check',
                'color' => 'coral',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Best Rated',
                'subtitle' => '{average_rating}/5 average rating', // {average_rating} replaced with actual rating
                'icon' => 'fa-star',
                'color' => 'green',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => '24/7 Support',
                'subtitle' => 'Always here to help',
                'icon' => 'fa-headset',
                'color' => 'purple',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($features as $feature) {
            HeroAlternativesFeature::create([
                'hero_alternative_setting_id' => $heroSetting->id,
                'title' => $feature['title'],
                'subtitle' => $feature['subtitle'],
                'icon' => $feature['icon'],
                'color' => $feature['color'],
                'sort_order' => $feature['sort_order'],
                'is_active' => $feature['is_active'],
            ]);
        }

        // Create Trust Badges (3 badges)
        $trustBadges = [
            [
                'text' => 'No booking fees',
                'icon' => 'fa-check-circle',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'text' => 'Free cancellation',
                'icon' => 'fa-check-circle',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'text' => 'Instant confirmation',
                'icon' => 'fa-check-circle',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($trustBadges as $badge) {
            HeroAlternativesTrustBadge::create([
                'hero_al_setting_id' => $heroSetting->id,
                'text' => $badge['text'],
                'icon' => $badge['icon'],
                'sort_order' => $badge['sort_order'],
                'is_active' => $badge['is_active'],
            ]);
        }
    }
}
