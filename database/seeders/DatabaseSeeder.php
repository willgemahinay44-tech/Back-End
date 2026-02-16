<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create categories
        $tech = Category::create(['name' => 'Technology']);
        $lifestyle = Category::create(['name' => 'Lifestyle']);
        $business = Category::create(['name' => 'Business']);
        $sport = Category::create(['name' => 'Sport']);
        $funny = Category::create(['name' => 'Funny']);
        $knowledge = Category::create(['name' => 'Knowledge']);

        // Create sample posts
        Post::create([
            'title' => 'Getting Started with Laravel',
            'text' => 'Laravel is a modern PHP framework that makes web development enjoyable. In this post, we\'ll explore the basics of Laravel and how to get started with your first project.',
            'category_id' => $tech->id,
        ]);

        Post::create([
            'title' => 'Top 10 Productivity Tips',
            'text' => 'Productivity is key to success. Here are 10 proven tips to help you boost your productivity and achieve your goals faster than ever before.',
            'category_id' => $lifestyle->id,
        ]);

        Post::create([
            'title' => 'The Future of E-Commerce',
            'text' => 'E-Commerce is rapidly evolving with new technologies emerging every day. Learn about the trends that will shape the future of online shopping.',
            'category_id' => $business->id,
        ]);
    }
}

