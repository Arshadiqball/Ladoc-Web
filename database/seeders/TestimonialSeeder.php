<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Michael Williams',
                'avatar' => 'assets/img/avatar-1.jpg',
                'location' => 'Marina',
                'designation' => 'Business Owner',
                'content' => 'Working with them was an incredible experience! They made the entire process of buying my new home seamless and stress-free. The team was professional, responsive, and genuinely cared about my needs.',
                'rating' => 5,
                'status' => 'active',
                'order' => 1,
            ],
            [
                'name' => 'Sarah Thomas',
                'avatar' => 'assets/img/avatar-2.jpg',
                'location' => 'Downtown',
                'designation' => 'Interior Designer',
                'content' => 'Working with them was an incredible experience! They made the entire process of buying my new home seamless and stress-free. The team was professional, responsive, and genuinely cared about my needs.',
                'rating' => 5,
                'status' => 'active',
                'order' => 2,
            ],
            [
                'name' => 'David Martinez',
                'avatar' => 'assets/img/avatar-3.jpg',
                'location' => 'Business Bay',
                'designation' => 'Entrepreneur',
                'content' => 'Working with them was an incredible experience! They made the entire process of buying my new home seamless and stress-free. The team was professional, responsive, and genuinely cared about my needs.',
                'rating' => 5,
                'status' => 'active',
                'order' => 3,
            ],
            [
                'name' => 'Jennifer Anderson',
                'avatar' => 'assets/img/avatar-1.jpg',
                'location' => 'Dubai Marina',
                'designation' => 'Marketing Manager',
                'content' => 'Exceptional service from start to finish. They understood exactly what I was looking for and delivered beyond my expectations. Highly recommend their services!',
                'rating' => 5,
                'status' => 'active',
                'order' => 4,
            ],
            [
                'name' => 'Robert Johnson',
                'avatar' => 'assets/img/avatar-2.jpg',
                'location' => 'JBR',
                'designation' => 'Investment Banker',
                'content' => 'Professional, knowledgeable, and always available to answer questions. They made finding the perfect venue for my event effortless. Thank you for the outstanding service!',
                'rating' => 5,
                'status' => 'active',
                'order' => 5,
            ],
            [
                'name' => 'Lisa Brown',
                'avatar' => 'assets/img/avatar-3.jpg',
                'location' => 'Palm Jumeirah',
                'designation' => 'Lifestyle Blogger',
                'content' => 'Amazing experience working with this team! Their attention to detail and commitment to excellence is unmatched. Will definitely work with them again.',
                'rating' => 5,
                'status' => 'active',
                'order' => 6,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
