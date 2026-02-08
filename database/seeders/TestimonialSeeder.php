<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Jennifer Walsh',
                'designation' => 'Traveler',
                'company' => 'City Tour',
                'photo' => null,
                'text' => 'Fuga veniam officiis veritatis ipsum maxime voluptates deleniti necessitatibus. Sunt ea eius perferendis quia numquam qui.',
                'rating' => 4,
                'order_no' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Mark Rodriguez',
                'designation' => 'Business Traveler',
                'company' => 'Tech Corp',
                'photo' => null,
                'text' => 'AroundUz made our family trip to Uzbekistan absolutely unforgettable. From the bustling bazaars of Bukhara to the stunning architecture of Samarkand, every moment was perfectly organized.',
                'rating' => 5,
                'order_no' => 2,
                'status' => 'active',
            ],
            [
                'name' => 'Amanda Chen',
                'designation' => 'Adventure Seeker',
                'company' => null,
                'photo' => null,
                'text' => 'The guides were incredibly knowledgeable and friendly. They shared fascinating stories about the Silk Road and local culture. Highly recommend this platform!',
                'rating' => 5,
                'order_no' => 3,
                'status' => 'active',
            ],
            [
                'name' => 'David Thompson',
                'designation' => 'Photographer',
                'company' => 'Travel Magazine',
                'photo' => null,
                'text' => 'As a travel photographer, I needed flexibility and local expertise. AroundUz delivered beyond expectations. The hidden gems they showed me were extraordinary.',
                'rating' => null, // No rating
                'order_no' => 4,
                'status' => 'active',
            ],
            [
                'name' => 'Sarah Johnson',
                'designation' => 'Solo Traveler',
                'company' => null,
                'photo' => null,
                'text' => 'I felt safe and welcomed throughout my entire journey. The attention to detail and personalized service made this trip one of the best experiences of my life.',
                'rating' => 5,
                'order_no' => 5,
                'status' => 'active',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
