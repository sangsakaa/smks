<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = \App\Models\Student::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'nis'  => $this->faker->unique()->numerify('#####'), // 5 digit angka unik
        ];
    }
}
