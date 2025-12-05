<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $categories = [
            ['name' => 'Technology', 'slug' => 'technology'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle'],
            ['name' => 'Writing', 'slug' => 'writing'],
        ];

        foreach ($categories as $cat) {
            \App\Models\Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $tags = [
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'Vue', 'slug' => 'vue'],
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'JavaScript', 'slug' => 'javascript'],
            ['name' => 'API', 'slug' => 'api'],
        ];

        foreach ($tags as $tag) {
            \App\Models\Tag::firstOrCreate(['slug' => $tag['slug']], $tag);
        }

        \App\Models\Post::factory(10)->create([
            'author_id' => $admin->id,
            'category_id' => \App\Models\Category::inRandomOrder()->first()->id,
        ])->each(function ($post) {
            $post->tags()->attach(\App\Models\Tag::inRandomOrder()->limit(2)->pluck('id'));
        });
    }
}
