<?php

namespace Database\Seeders;

use App\Models\Influencer;
use Illuminate\Database\Seeder;

class InfluencerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $influencers = [
            [
                'name' => 'Alex Carter',
                'slug' => 'alex-carter',
                'image' => 'assets/img/team-img-1.jpg',
                'location' => 'Downtown',
                'bio' => 'Professional model and lifestyle influencer',
                'instagram' => 'https://instagram.com/alexcarter',
                'status' => 'active',
                'order' => 1,
            ],
            [
                'name' => 'Sarah Mitchell',
                'slug' => 'sarah-mitchell',
                'image' => 'assets/img/team-img-2.jpg',
                'location' => 'Marina',
                'bio' => 'Fashion model and brand ambassador',
                'instagram' => 'https://instagram.com/sarahmitchell',
                'status' => 'active',
                'order' => 2,
            ],
            [
                'name' => 'James Wilson',
                'slug' => 'james-wilson',
                'image' => 'assets/img/team-img-3.jpg',
                'location' => 'Business Bay',
                'bio' => 'Fitness influencer and lifestyle coach',
                'instagram' => 'https://instagram.com/jameswilson',
                'status' => 'active',
                'order' => 3,
            ],
            [
                'name' => 'Emily Davis',
                'slug' => 'emily-davis',
                'image' => 'assets/img/team-img-4.jpg',
                'location' => 'JBR',
                'bio' => 'Travel and lifestyle content creator',
                'instagram' => 'https://instagram.com/emilydavis',
                'status' => 'active',
                'order' => 4,
            ],
            [
                'name' => 'Michael Brown',
                'slug' => 'michael-brown',
                'image' => 'assets/img/team-img-1.jpg',
                'location' => 'Dubai Mall',
                'bio' => 'Luxury lifestyle influencer',
                'instagram' => 'https://instagram.com/michaelbrown',
                'status' => 'active',
                'order' => 5,
            ],
            [
                'name' => 'Jessica Taylor',
                'slug' => 'jessica-taylor',
                'image' => 'assets/img/team-img-2.jpg',
                'location' => 'City Walk',
                'bio' => 'Beauty and fashion model',
                'instagram' => 'https://instagram.com/jessicataylor',
                'status' => 'active',
                'order' => 6,
            ],
        ];

        foreach ($influencers as $influencer) {
            Influencer::create($influencer);
        }
    }
}
