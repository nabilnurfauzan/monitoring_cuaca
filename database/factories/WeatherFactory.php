<?php

namespace Database\Factories;

use App\Models\Weather;
use Illuminate\Database\Eloquent\Factories\Factory;

class WeatherFactory extends Factory
{
    protected $model = Weather::class;

    public function definition(): array
    {
        $locations = ['Tegal', 'Semarang', 'Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Malang', 'Solo'];

        return [
            'location'    => $this->faker->randomElement($locations),
            'temperature' => $this->faker->randomFloat(1, 18, 34),   // 18.0 - 34.0 C
            'humidity'    => $this->faker->numberBetween(40, 95),    // %
            'wind_speed'  => $this->faker->randomFloat(1, 2, 40),    // km/jam
            'condition'   => $this->faker->randomElement(Weather::conditions()),
            'recorded_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
