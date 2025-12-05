<?php

namespace Database\Seeders;

use App\Models\User;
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
        // 1. Create specific users
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        $editor = User::firstOrCreate(
            ['email' => 'editor@example.com'],
            [
                'name' => 'Editor User',
                'password' => 'password',
                'role' => 'editor',
            ]
        );

        $viewer = User::firstOrCreate(
            ['email' => 'viewer@example.com'],
            [
                'name' => 'Viewer User',
                'password' => 'password',
                'role' => 'viewer',
            ]
        );

        // 2. Create Categories
        $categories = \App\Models\Category::factory(5)->create();

        // 3. Create Tags
        $tags = \App\Models\Tag::factory(8)->create();

        // 4. Create Posts for Admin and Editor
        $posts = \App\Models\Post::factory(20)->recycle([$admin, $editor])->recycle($categories)->create()->each(function ($post) use ($tags) {
            $post->tags()->attach($tags->random(rand(2, 4)));
        });

        // 5. Create Comments (including guest comments)
        \App\Models\Comment::factory(50)->recycle($posts)->recycle([$admin, $editor, $viewer])->create();
    }
}
