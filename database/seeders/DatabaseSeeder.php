<?php

namespace Database\Seeders;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting database seeding...');
        $this->command->info('');

        $this->call([
            EventCategorySeeder::class,
            VenueSeeder::class,
            EventSeeder::class,
            BannerSeeder::class,
            UserSeeder::class,
            PostSeeder::class,
            InfluencerSeeder::class,
            TestimonialSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('All done! Your database is ready.');
        $this->command->info('');
        $this->command->info('Next steps:');
        $this->command->info('1. Visit the home page: ' . url('/'));
        $this->command->info('2. Check all sections are displaying correctly');
        $this->command->info('3. Upload real images to replace placeholders');
        $this->command->info('4. Update content in admin panel');
    }
}
