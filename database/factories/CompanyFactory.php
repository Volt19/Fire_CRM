<?php
// database/factories/CompanyFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        $industries = ['Technology', 'Healthcare', 'Finance', 'Education', 'Retail', 'Manufacturing', 'Consulting'];
        
        return [
            'name' => $this->faker->company(),
            'industry' => $this->faker->randomElement($industries),
            'site_url' => $this->faker->url(),
            'address' => $this->faker->address(),
            'phone' => $this->faker->phoneNumber(),
        ];
    }
}