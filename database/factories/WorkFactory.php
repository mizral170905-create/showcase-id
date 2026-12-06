<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Work;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Work>
 */
class WorkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'user_id' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(10, 9999),
            'description' => fake()->paragraph(),
            'image_url' => 'https://images.unsplash.com/photo-'.fake()->randomElement([
                '1522202176988-66273c2fd55f',
                '1460925895917-afdab827c52f',
                '1517694712202-14dd9538aa97',
                '1498050108023-c5249f4df085',
                '1558655146-d09347e92766',
                '1522542550221-31fd19575a2d',
            ]).'?auto=format&fit=crop&w=1200&q=80',
            'category' => fake()->randomElement(['UI/UX', 'Branding', 'Illustration', 'Web App', 'Photography']),
            'tags' => fake()->randomElements(['laravel', 'vue', 'design', 'portfolio', 'tailwind', 'inertia', 'mobile', 'branding'], 3),
            'live_url' => fake()->optional(0.7)->url(),
            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => null,
        ]);
    }
}
