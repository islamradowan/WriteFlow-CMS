<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isGuest = fake()->boolean(30); // 30% chance of guest comment

        return [
            'body' => fake()->paragraph(),
            'status' => fake()->randomElement(['approved', 'pending', 'spam']),
            'post_id' => \App\Models\Post::factory(),
            'user_id' => $isGuest ? null : \App\Models\User::factory(),
            'author_name' => $isGuest ? fake()->name() : null,
            'author_email' => $isGuest ? fake()->safeEmail() : null,
            'created_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'updated_at' => function (array $attributes) {
                return $attributes['created_at'];
            },
        ];
    }
}
