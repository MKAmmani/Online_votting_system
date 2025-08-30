<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Voter;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key constraints for SQLite
        DB::statement('PRAGMA foreign_keys = OFF;');

        // Truncate tables to ensure a clean slate
        DB::table('votes')->truncate();
        DB::table('candidates')->truncate();
        DB::table('voters')->truncate();
        DB::table('departments')->truncate();
        DB::table('users')->truncate();

        // Re-enable foreign key constraints
        DB::statement('PRAGMA foreign_keys = ON;');

        // Create exactly 4 departments
        $departmentNames = [
            'Software Engineering',
            'Computer Science',
            'Cybersecurity',
            'Information Technology',
        ];

        foreach ($departmentNames as $name) {
            $this->command->info("Creating department: $name");
            Department::firstOrCreate(
                ['department_name' => $name],
                ['department_name' => $name]
            );
        }

        // Create an admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // Create 50 voters
        Voter::factory()->count(50)->create();

        // Create 12 candidates (2 per position)
        $positions = [
            'President',
            'Vice President',
            'Secretary General',
            'Vice Secretary',
            'PRO',
            'Others',
        ];

        foreach ($positions as $position) {
            Candidate::factory()->count(2)->create([
                'position' => $position,
                'department_id' => Department::inRandomOrder()->first()->id,
            ]);
        }

        // Create 100 votes
        Vote::factory()->count(100)->create()->each(function ($vote) {
            // Update the voter's is_voted status
            $voter = Voter::find($vote->voter_id);
            $voter->is_voted = true;
            $voter->save();
        });
    }
}