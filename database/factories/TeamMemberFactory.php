<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => fake()->jobTitle(),
            'bio' => fake()->paragraphs(2, true),
            'image_path' => null,
            'facebook_url' => fake()->optional()->url(),
            'twitter_url' => fake()->optional()->url(),
            'linkedin_url' => fake()->optional()->url(),
            'is_leadership' => fake()->boolean(30), // 30% chance of being leadership
            'order' => fake()->numberBetween(1, 100),
        ];
    }

    /**
     * Indicate that the team member is leadership.
     */
    public function leadership(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_leadership' => true,
        ]);
    }

    /**
     * Indicate that the team member is not leadership.
     */
    public function member(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_leadership' => false,
        ]);
    }
}
