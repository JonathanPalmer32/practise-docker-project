<?php

namespace Database\Factories;

use App\Models\Reminder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reminder>
 */
class ReminderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'body' => fake()->paragraph(),
            'remind_at' => now()->addDay(),
            'sent_at' => null,
        ];
    }

    public function due(): static
    {
        return $this->state(fn () => ['remind_at' => now()->subMinute()]);
    }

    public function sent(): static
    {
        return $this->state(fn () => ['sent_at' => now()]);
    }
}
