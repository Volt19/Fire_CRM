<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Meeting>
 */
class MeetingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => \App\Models\Company::inRandomOrder()->first()->id ?? 1,
            'title' => $this->faker->randomElement([
                'Project Kickoff',
                'Quarterly Review',
                'Sales Pitch',
                'Technical Discovery',
                'Follow-up Call',
                'Contract Negotiation'
            ]),
            'scheduled_on' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'status' => $this->faker->randomElement(['scheduled', 'completed', 'cancelled']),
            'location' => $this->faker->boolean(70) ? 'Zoom / Remote' : $this->faker->address(),
        ];
    }
}
