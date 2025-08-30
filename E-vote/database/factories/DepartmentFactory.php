<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Department;

class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    protected static $departmentNames = [
        'Software Engineering',
        'Computer Science',
        'Cybersecurity',
        'Information Technology',
    ];

    protected static $index = 0;

    public function definition()
    {
        $name = static::$departmentNames[static::$index % count(static::$departmentNames)];
        static::$index++;

        return [
            'department_name' => $name,
        ];
    }
}