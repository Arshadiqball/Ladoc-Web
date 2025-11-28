<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This seeder will populate all data needed for the home page:
     * - Banners
     * - Featured Events
     * - Venues
     * - Trending Events
     * - Influencers
     * - Testimonials
     * - Blog Posts
     */
    public function run(): void
    {
        // Seed in order
        $this->call([
            // First seed venues and categories if not exists
            VenueSeeder::class,
            EventCategorySeeder::class,

            // Then seed banners
            BannerSeeder::class,

            // Seed events (both featured and trending)
            EventSeeder::class,

            // Seed influencers
            InfluencerSeeder::class,

            // Seed testimonials
            TestimonialSeeder::class,

            // Seed blog posts
            PostSeeder::class,
        ]);

        $this->command->info('✅ Home page data seeded successfully!');
        $this->command->info('');
        $this->command->info('Summary:');
        $this->command->info('- Banners: Check active banners');
        $this->command->info('- Events: Check featured & trending events');
        $this->command->info('- Venues: Check active venues');
        $this->command->info('- Influencers: Check team members');
        $this->command->info('- Testimonials: Check client reviews');
        $this->command->info('- Posts: Check published blog posts');
    }
}
