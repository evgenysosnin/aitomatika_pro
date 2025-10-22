<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PostAfterOpenai>
 */
class PostAfterOpenaiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role' => 'assistant',
            'title' => $this->faker->sentence(6),
            'content' => $this->faker->paragraphs(3, true),
            'finish_reason' => 'stop',
            'launch_id' => 1,
            'photo_keywords' => $this->faker->words(3, true),
            'image_url' => $this->faker->imageUrl(),
            'brand' => $this->faker->company(),
            'adv_eval' => $this->faker->numberBetween(1, 10),
            'hashtags' => '#' . $this->faker->word() . ' #' . $this->faker->word(),
            'immediate_posting_session_uuid' => null,
            'immediate_posted_at' => null,
        ];
    }
}
