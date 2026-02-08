<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $destinations = [
            [
                'name' => 'Tashkent',
                'tagline' => 'Modern capital with deep history',
                'description' => 'Explore museums, metro stations, local bazaars and modern city life.',
                'image' => 'destinations/tashkent.jpg',
                'featured' => 1,
                'order' => 1,
            ],
            [
                'name' => 'Samarkand',
                'tagline' => 'Heart of the Silk Road',
                'description' => 'Registan Square, madrasas, and timeless architecture.',
                'image' => 'destinations/samarkand.jpg',
                'featured' => 1,
                'order' => 2,
            ],
            [
                'name' => 'Bukhara',
                'tagline' => 'A living museum city',
                'description' => 'Ancient mosques, trading domes, and historic streets.',
                'image' => 'destinations/bukhara.jpg',
                'featured' => 0,
                'order' => 3,
            ],
            [
                'name' => 'Khiva',
                'tagline' => 'Walled city of wonders',
                'description' => 'Itchan Kala, minarets and old city vibes.',
                'image' => 'destinations/khiva.jpg',
                'featured' => 0,
                'order' => 4,
            ],
        ];

        foreach ($destinations as $d) {
            $slug = Str::slug($d['name']);

            $destinationId = DB::table('destinations')->insertGetId([
                'name' => $d['name'],
                'slug' => $slug,
                'tagline' => $d['tagline'],
                'description' => $d['description'],
                'image' => $d['image'],
                'guides_count' => 0,
                'agencies_count' => 0,
                'tours_count' => null,
                'featured' => $d['featured'],
                'order' => $d['order'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // highlights (sample)
            $highlights = [
                [
                    'title' => 'Top attractions',
                    'description' => 'Most visited places and landmarks.',
                    'icon' => 'landmark',
                    'image' => null,
                    'order' => 1,
                ],
                [
                    'title' => 'Food & culture',
                    'description' => 'Local cuisine and cultural experiences.',
                    'icon' => 'utensils',
                    'image' => null,
                    'order' => 2,
                ],
                [
                    'title' => 'Best time to visit',
                    'description' => 'Recommended seasons and travel tips.',
                    'icon' => 'calendar',
                    'image' => null,
                    'order' => 3,
                ],
            ];

            foreach ($highlights as $h) {
                DB::table('destination_highlights')->insert([
                    'destination_id' => $destinationId,
                    'title' => $h['title'],
                    'description' => $h['description'],
                    'icon' => $h['icon'],
                    'image' => $h['image'],
                    'order' => $h['order'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
