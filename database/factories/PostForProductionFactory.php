<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PostForProduction>
 */
class PostForProductionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'is_draft' => true,
            'creator_user_id' => 1,
            'title' => $this->faker->sentence(6),
            'content' => $this->faker->paragraphs(3, true),
            'image_url' => $this->faker->imageUrl(),
            'publish_time' => null,
            'published_at' => null,
            'hash_tags' => '#' . $this->faker->word() . ' #' . $this->faker->word(),
            'post_after_ai_id' => null,
        ];
    }
}
