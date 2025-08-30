<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vote;
use App\Models\Voter;
use App\Models\Candidate;

class VoteFactory extends Factory
{
    protected $model = Vote::class;

    public function definition()
    {
        return [
            'voter_id' => Voter::inRandomOrder()->first()->id,
            'candidate_id' => Candidate::inRandomOrder()->first()->id,
            'vote_timestamp' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}