<?php

namespace Database\Seeders;

use App\Models\EventCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Breakfast', 'description' => 'Morning breakfast events'],
            ['name' => 'Lunch', 'description' => 'Afternoon lunch events'],
            ['name' => 'Dinner', 'description' => 'Evening dinner events'],
            ['name' => 'Brunch', 'description' => 'Weekend brunch events'],
            ['name' => 'Club', 'description' => 'Night club events'],
            ['name' => 'Pool and Beach Venue', 'description' => 'Pool and beach events'],
            ['name' => 'Special Event', 'description' => 'Special occasion events'],
        ];

        foreach ($categories as $category) {
            EventCategory::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => true,
            ]);
        }
    }
}
