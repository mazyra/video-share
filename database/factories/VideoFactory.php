<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        // $persionFaker = \Faker\Factory::create('fa_IR');

        return [
            'name' => $this->faker->name(),
            'url' => $this->faker->imageUrl(440, 280, 'animals', true),
            'length' => $this->faker->randomNumber(3),
            'slug' => $this->faker->slug(),
            'description' => $this->faker->realText(128)
        ];
    }
}
