<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Candidate;
use App\Models\Department;

class CandidateFactory extends Factory
{
    protected $model = Candidate::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'department_id' => Department::inRandomOrder()->first()->id ?? 1,
            'position' => $this->faker->randomElement([
                'President',
                'Vice President',
                'Secretary General',
                'Vice Secretary',
                'PRO',
                'Others',
            ]),
        ];
    }
}