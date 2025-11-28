<?php

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
        $venues = [
            [
                'name' => 'China White Pool',
                'location' => 'Downtown',
                'address' => 'Dubai Downtown, Sheikh Zayed Road',
                'capacity' => 200,
                'image' => 'assets/img/Friday_Shuffle_1500x1500-min.webp',
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'name' => 'Marina Towers',
                'location' => 'Dubai Marina',
                'address' => 'Dubai Marina, Marina Walk',
                'capacity' => 150,
                'image' => 'assets/img/attiko_sky-3524-2023-03-27.webp',
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'name' => 'Dxb Experience',
                'location' => 'Business Bay',
                'address' => 'Business Bay, Bay Avenue',
                'capacity' => 300,
                'image' => 'assets/img/31a24b_f4121912330a4f028efb9bc6d8029949~mv2.avif',
                'is_featured' => true,
                'order' => 3,
            ],
            [
                'name' => 'WelFit',
                'location' => 'Downtown',
                'address' => 'Downtown Dubai, Financial Centre',
                'capacity' => 180,
                'image' => 'assets/img/23839842-9f58-44e1-8c49-af1e8b2a5ccb.avif',
                'is_featured' => true,
                'order' => 4,
            ],
            [
                'name' => 'Playa Pacha',
                'location' => 'Dubai Bay',
                'address' => 'Dubai Bay, Waterfront',
                'capacity' => 250,
                'image' => 'assets/img/OASIS_2024-8942-2024-06-10.webp',
                'is_featured' => true,
                'order' => 5,
            ],
        ];

        foreach ($venues as $venue) {
            Venue::create([
                'name' => $venue['name'],
                'slug' => Str::slug($venue['name']),
                'location' => $venue['location'],
                'address' => $venue['address'],
                'capacity' => $venue['capacity'],
                'description' => "Experience the best of Dubai at {$venue['name']}. Located in {$venue['location']}, this venue offers an unforgettable experience.",
                'image' => $venue['image'],
                'is_featured' => $venue['is_featured'],
                'is_active' => true,
                'order' => $venue['order'],
                'meta_title' => $venue['name'] . ' - La Dolce Vita',
                'meta_description' => "Book your experience at {$venue['name']} in {$venue['location']}. Capacity: {$venue['capacity']} guests.",
            ]);
        }
    }
}
