<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::first();

        $posts = [
            [
                'title' => 'Adriatique Present X this November 15 at Ushuaïa Dubai',
                'excerpt' => 'Join us for an unforgettable night with Adriatique at Ushuaïa Dubai.',
                'content' => 'Experience the magic of electronic music with Adriatique at Ushuaïa Dubai. This special event promises to deliver an extraordinary night of music and entertainment...',
                'featured_image' => 'assets/img/Day2-0342.jpg',
                'reading_time' => 5,
            ],
            [
                'title' => 'Where to go every night of the week in Dubai',
                'excerpt' => 'Discover the best venues and events happening every night in Dubai.',
                'content' => 'Dubai never sleeps, and neither should you! From Monday to Sunday, discover the best places to visit and events to attend throughout the week...',
                'featured_image' => 'assets/img/Friday_Shuffle_1500x1500-min.webp',
                'reading_time' => 10,
            ],
            [
                'title' => 'Top 10 Beach Clubs in Dubai 2025',
                'excerpt' => 'Explore the most luxurious beach clubs Dubai has to offer.',
                'content' => 'Dubai is home to some of the worlds most stunning beach clubs. From pristine beaches to world-class service...',
                'featured_image' => 'assets/img/OASIS_2024-8942-2024-06-10.webp',
                'reading_time' => 8,
            ],
        ];

        foreach ($posts as $postData) {
            Post::create([
                'title' => $postData['title'],
                'slug' => Str::slug($postData['title']),
                'excerpt' => $postData['excerpt'],
                'content' => $postData['content'],
                'featured_image' => $postData['featured_image'],
                'author_id' => $author->id,
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(rand(1, 30)),
                'reading_time' => $postData['reading_time'],
                'meta_title' => $postData['title'],
                'meta_description' => $postData['excerpt'],
            ]);
        }
    }
}
