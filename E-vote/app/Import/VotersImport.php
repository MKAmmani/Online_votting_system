<?php

namespace App\Imports;

use App\Models\Voter;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;


{
    public function model(array $row)
    {
        // Check if voter already exists
        $existingVoter = Voter::where('registration_number', $row['registration_number'])
            ->orWhere('phone_number', $row['phone_number'])
            ->first();

        if ($existingVoter) {
            return null; // Skip duplicate voters
        }

        return new Voter([
            'registration_number' => $row['registration_number'],
            'phone_number' => $row['phone_number'],
            'department' => $row['department'],
            'is_voted' => false,
        ]);
    }

    public function rules(): array
    {
        return [
            'registration_number' => 'required|string|max:20|unique:voters,registration_number',
            'phone_number' => 'required|string|max:15|unique:voters,phone_number',
            'department' => 'required|string|max:50|exists:departments,department_name',
        ];
    }
}