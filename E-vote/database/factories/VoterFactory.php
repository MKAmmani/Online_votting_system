<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Voter;
use App\Models\Department;

class VoterFactory extends Factory
{
    protected $model = Voter::class;

    public function definition()
    {
        return [
            'registration_number' => $this->faker->unique()->regexify('CST/[0-9]{2}/SWE/[0-9]{5}'),
            'phone_number' => $this->faker->unique()->phoneNumber,
            'department_id' => Department::inRandomOrder()->first()->id ?? 1,
            'is_voted' => $this->faker->boolean(30),
        ];
    }
}