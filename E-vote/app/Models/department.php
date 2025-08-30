<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Department extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;


    protected $fillable = [
        'department_name',
    ];

    /**
     * Get the voters belonging to the department.
     */
    public function voters()
    {
        return $this->hasMany(Voter::class);
    }

    /**
     * Get the candidates belonging to the department.
     */
    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}