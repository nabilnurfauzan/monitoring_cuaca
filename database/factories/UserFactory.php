<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name'     => $this->faker->name(),
            'email'    => $this->faker->unique()->safeEmail(),
            'phone'    => $this->faker->numerify('08##########'),
            'location' => $this->faker->city(),
            'bio'      => $this->faker->sentence(12),
            'password' => bcrypt('password'),
        ];
    }
}
