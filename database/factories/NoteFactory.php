<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Note>
 */
class NoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id'    => \App\Models\Company::inRandomOrder()->first()->id ?? 1,
            'author_id'     => \App\Models\User::inRandomOrder()->first()->id ?? 1,
            'template_name' => $this->faker->randomElement(['General', 'Discovery', 'Technical', 'Follow-up']),
            'content'       => $this->faker->paragraph(3),
        ];
    }
}
