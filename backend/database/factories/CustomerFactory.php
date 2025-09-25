<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'name' => $this->faker->name(),
			'email' => $this->faker->unique()->safeEmail(),
			'phone' => $this->faker->optional()->phoneNumber(),
			'address' => $this->faker->optional()->address(),
			'company' => $this->faker->optional()->company(),
			'notes' => $this->faker->optional()->realText(100),
		];
	}
}
