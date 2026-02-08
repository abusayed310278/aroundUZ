<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Pick an existing user (admin) as author
        $authorId = DB::table('users')->where('email', 'admin@arounduz.com')->value('id')
            ?? DB::table('users')->orderBy('id')->value('id');

        // Pick an admin approver
        $approverId = DB::table('users')->where('email', 'admin@arounduz.com')->value('id')
            ?? $authorId;

        /*
        |--------------------------------------------------------------------------
        | Categories (safe upsert)
        |--------------------------------------------------------------------------
        */
        $categories = [
            ['name' => 'Travel Tips', 'color' => '#87CEEB', 'description' => 'Guides and tips for travelers', 'icon' => 'map', 'order' => 1],
            ['name' => 'Food',       'color' => '#FFB703', 'description' => 'Local cuisine and recommendations', 'icon' => 'utensils', 'order' => 2],
            ['name' => 'Culture',    'color' => '#8ECAE6', 'description' => 'Traditions, history and culture', 'icon' => 'landmark', 'order' => 3],
            ['name' => 'Itinerary',  'color' => '#2A9D8F', 'description' => 'Ready-made travel routes and plans', 'icon' => 'route', 'order' => 4],
            ['name' => 'Photography','color' => '#E76F51', 'description' => 'Photo spots and camera tips', 'icon' => 'camera', 'order' => 5],
        ];

        $categoryIds = [];
        foreach ($categories as $c) {
            $slug = Str::slug($c['name']);

            DB::table('blog_categories')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name' => $c['name'],
                    'color' => $c['color'],
                    'description' => $c['description'],
                    'icon' => $c['icon'],
                    'active' => 1,
                    'order' => $c['order'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $categoryIds[$slug] = DB::table('blog_categories')->where('slug', $slug)->value('id');
        }

        /*
        |--------------------------------------------------------------------------
        | Tags (safe upsert)
        |--------------------------------------------------------------------------
        */
        $tags = [
            'silk road', 'uzbekistan', 'budget', 'family', 'food', 'history',
            'samarkand', 'bukhara', 'tashkent', 'nature', 'photography', 'festival'
        ];

        $tagIds = [];
        foreach ($tags as $t) {
            $slug = Str::slug($t);

            DB::table('blog_tags')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name' => ucwords($t),
                    // keep posts_count but don’t reset if exists
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $tagIds[$slug] = DB::table('blog_tags')->where('slug', $slug)->value('id');
        }

        /*
        |--------------------------------------------------------------------------
        | Posts (10)
        |--------------------------------------------------------------------------
        */
        $posts = [
            [
                'title' => 'Best time to visit Uzbekistan',
                'excerpt' => 'Plan your trip with the best seasons, weather tips and festivals.',
                'content' => '<p>Uzbekistan is most comfortable in spring (March–May) and autumn (September–November). These seasons bring mild weather, fewer crowds, and beautiful city colors.</p><p>In summer, explore early mornings and evenings to avoid heat. In winter, enjoy low season prices and quiet streets.</p>',
                'cover_image' => 'blog/covers/uzbekistan-seasons.jpg',
                'category_slug' => 'travel-tips',
                'featured' => 1,
                'status' => 'approved',
                'tags' => ['uzbekistan', 'festival', 'family'],
                'images' => [
                    ['path' => 'blog/posts/seasons-1.jpg', 'caption' => 'Spring vibes', 'order' => 1],
                    ['path' => 'blog/posts/seasons-2.jpg', 'caption' => 'Autumn colors', 'order' => 2],
                ],
            ],
            [
                'title' => 'Top food you must try in Tashkent',
                'excerpt' => 'From plov to samsa — a quick foodie guide.',
                'content' => '<p>Tashkent is a food paradise. Start with plov, try crispy samsa, and finish with green tea and local sweets.</p><p>Visit local bazaars for the freshest experience.</p>',
                'cover_image' => 'blog/covers/tashkent-food.jpg',
                'category_slug' => 'food',
                'featured' => 0,
                'status' => 'approved',
                'tags' => ['food', 'tashkent', 'uzbekistan'],
                'images' => [
                    ['path' => 'blog/posts/food-1.jpg', 'caption' => 'Traditional plov', 'order' => 1],
                ],
            ],
            [
                'title' => 'Silk Road history in 5 places',
                'excerpt' => 'A simple route to feel the Silk Road heritage.',
                'content' => '<p>Follow the Silk Road highlights through Samarkand, Bukhara and beyond. These cities still carry the spirit of old trading routes.</p><ul><li>Registan (Samarkand)</li><li>Ark Fortress (Bukhara)</li><li>Old bazaars</li></ul>',
                'cover_image' => 'blog/covers/silk-road.jpg',
                'category_slug' => 'culture',
                'featured' => 1,
                'status' => 'approved',
                'tags' => ['silk road', 'history', 'samarkand', 'bukhara'],
                'images' => [],
            ],
            [
                'title' => '3-day itinerary: Tashkent → Samarkand',
                'excerpt' => 'A perfect 3-day plan for first-time visitors.',
                'content' => '<p>Day 1: Explore Tashkent city center and Chorsu Bazaar.</p><p>Day 2: High-speed train to Samarkand + Registan at sunset.</p><p>Day 3: Shah-i-Zinda and local crafts market.</p>',
                'cover_image' => 'blog/covers/itinerary-3days.jpg',
                'category_slug' => 'itinerary',
                'featured' => 1,
                'status' => 'approved',
                'tags' => ['itinerary', 'tashkent', 'samarkand', 'family'],
                'images' => [
                    ['path' => 'blog/posts/itinerary-1.jpg', 'caption' => 'Train ride vibes', 'order' => 1],
                    ['path' => 'blog/posts/itinerary-2.jpg', 'caption' => 'Registan at sunset', 'order' => 2],
                ],
            ],
            [
                'title' => 'Budget travel tips for Uzbekistan',
                'excerpt' => 'Save money with smart transport, food and hotel choices.',
                'content' => '<p>Use trains between big cities, eat at local cafeterias, and book stays slightly outside the tourist center. Always compare agency vs DIY.</p>',
                'cover_image' => 'blog/covers/budget.jpg',
                'category_slug' => 'travel-tips',
                'featured' => 0,
                'status' => 'approved',
                'tags' => ['budget', 'uzbekistan'],
                'images' => [],
            ],
            [
                'title' => 'Family travel guide: what to know before you go',
                'excerpt' => 'Comfort tips for kids, food, stays and transport.',
                'content' => '<p>Family travel becomes easy when you plan rest stops, choose family rooms, and carry light snacks. Many locals are friendly and helpful.</p>',
                'cover_image' => 'blog/covers/family.jpg',
                'category_slug' => 'travel-tips',
                'featured' => 0,
                'status' => 'approved',
                'tags' => ['family', 'uzbekistan'],
                'images' => [
                    ['path' => 'blog/posts/family-1.jpg', 'caption' => 'Family-friendly walk', 'order' => 1],
                ],
            ],
            [
                'title' => 'Bukhara: walking route for old city lovers',
                'excerpt' => 'A simple walking path to cover the best historic spots.',
                'content' => '<p>Start at Lyabi-Hauz, walk to the old madrassas, explore artisan alleys, and finish at the Ark Fortress.</p>',
                'cover_image' => 'blog/covers/bukhara-walk.jpg',
                'category_slug' => 'culture',
                'featured' => 0,
                'status' => 'approved',
                'tags' => ['bukhara', 'history', 'silk road'],
                'images' => [
                    ['path' => 'blog/posts/bukhara-1.jpg', 'caption' => 'Old city streets', 'order' => 1],
                    ['path' => 'blog/posts/bukhara-2.jpg', 'caption' => 'Historic architecture', 'order' => 2],
                ],
            ],
            [
                'title' => 'Photography spots in Samarkand',
                'excerpt' => 'Where to take the best photos — sunrise and sunset tips included.',
                'content' => '<p>For the best shots, go early morning to avoid crowds. Registan, Shah-i-Zinda, and local streets offer amazing textures and colors.</p>',
                'cover_image' => 'blog/covers/samarkand-photo.jpg',
                'category_slug' => 'photography',
                'featured' => 1,
                'status' => 'approved',
                'tags' => ['photography', 'samarkand', 'uzbekistan'],
                'images' => [
                    ['path' => 'blog/posts/photo-1.jpg', 'caption' => 'Blue tiles', 'order' => 1],
                    ['path' => 'blog/posts/photo-2.jpg', 'caption' => 'Golden hour', 'order' => 2],
                ],
            ],
            [
                'title' => 'Nature escapes near Tashkent',
                'excerpt' => 'Short trips for mountains, lakes and fresh air.',
                'content' => '<p>If you want a break from the city, explore nearby mountain viewpoints and lakes. These are perfect for a day trip.</p>',
                'cover_image' => 'blog/covers/nature.jpg',
                'category_slug' => 'travel-tips',
                'featured' => 0,
                'status' => 'approved',
                'tags' => ['nature', 'tashkent', 'uzbekistan'],
                'images' => [],
            ],
            [
                'title' => 'Uzbek festivals travelers should know',
                'excerpt' => 'Culture events and festivals that make your trip memorable.',
                'content' => '<p>Festival seasons add color and local energy to your journey. Plan early, book hotels in advance, and enjoy traditional music and food.</p>',
                'cover_image' => 'blog/covers/festivals.jpg',
                'category_slug' => 'culture',
                'featured' => 0,
                'status' => 'approved',
                'tags' => ['festival', 'culture', 'uzbekistan'],
                'images' => [
                    ['path' => 'blog/posts/festival-1.jpg', 'caption' => 'Local celebration', 'order' => 1],
                ],
            ],
        ];

        foreach ($posts as $p) {
            $slug = Str::slug($p['title']);

            // Prevent duplicate post insert
            $existingPostId = DB::table('blog_posts')->where('slug', $slug)->value('id');
            if ($existingPostId) {
                continue;
            }

            $postId = DB::table('blog_posts')->insertGetId([
                'user_id' => $authorId,
                'category_id' => $categoryIds[$p['category_slug']] ?? null,
                'title' => $p['title'],
                'slug' => $slug,
                'excerpt' => $p['excerpt'],
                'content' => $p['content'],
                'cover_image' => $p['cover_image'],
                'featured' => $p['featured'],

                // approval fields
                'status' => $p['status'],                 // 'approved'
                'approved_by' => $approverId,
                'approved_at' => $now,
                'published_at' => $now,

                'rejection_reason' => null,

                'views_count' => 0,
                'likes_count' => 0,
                'comments_count' => 0,

                'meta_title' => $p['title'],
                'meta_description' => $p['excerpt'],
                'meta_keywords' => implode(',', $p['tags']),

                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ]);

            // pivot tags (avoid duplicates)
            foreach ($p['tags'] as $tag) {
                $tagId = $tagIds[Str::slug($tag)] ?? null;
                if (!$tagId) continue;

                $exists = DB::table('blog_post_tag')
                    ->where('blog_post_id', $postId)
                    ->where('blog_tag_id', $tagId)
                    ->exists();

                if (!$exists) {
                    DB::table('blog_post_tag')->insert([
                        'blog_post_id' => $postId,
                        'blog_tag_id' => $tagId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                // update posts_count
                DB::table('blog_tags')->where('id', $tagId)->increment('posts_count');
            }

            // images
            foreach ($p['images'] as $img) {
                DB::table('blog_post_images')->insert([
                    'blog_post_id' => $postId,
                    'image_path' => $img['path'],
                    'caption' => $img['caption'] ?? null,
                    'order' => $img['order'] ?? 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
