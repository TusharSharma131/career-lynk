<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\Category;
use App\Models\JobType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'title' => fake()->jobTitle(),
        'category_id' => \App\Models\Category::inRandomOrder()->value('id'),
        'job_type_id' => \App\Models\JobType::inRandomOrder()->value('id'),
        'user_id' => \App\Models\User::inRandomOrder()->value('id'),
        'vacancy' => rand(1,5),
        'salary' => fake()->numberBetween(10000, 100000),
        'location' => fake()->city(),
        'description' => fake()->paragraph(),
        'benefits' => fake()->text(),
        'responsibility' => fake()->text(),
        'qualifications' => fake()->text(),
        'keywords' => implode(',', fake()->words(3)),
        'experience' => rand(1,10),
        'company_name' => fake()->company(),
        'company_location' => fake()->city(),
        'company_website' => fake()->url(),
        ];
    }
}
