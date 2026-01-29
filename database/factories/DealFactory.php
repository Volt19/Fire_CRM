<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealFactory extends Factory
{
    public function definition(): array
    {
        $openedDate = $this->faker->dateTimeBetween('-6 months', 'now');
        $shouldClose = $this->faker->boolean(30); // 30% chance of being closed
        
        return [
            'company_id' => Company::factory(),
            'created_by' => User::factory(),
            'title' => $this->faker->randomElement([
                'Software Implementation',
                'Consulting Services',
                'Platform Development',
                'System Integration',
                'Digital Transformation',
                'Cloud Migration',
                'Data Analytics',
                'Mobile App Development',
                'Website Redesign',
                'Marketing Campaign'
            ]) . ' for ' . $this->faker->company(),
            'value' => $this->faker->randomFloat(2, 5000, 150000),
            'opened_at' => $openedDate,
            'closed_at' => $shouldClose ? $this->faker->dateTimeBetween($openedDate, 'now') : null,
            'description' => $this->faker->paragraph(3),
        ];
    }
}