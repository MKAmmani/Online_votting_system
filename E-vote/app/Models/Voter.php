<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Voter extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $guarded = []; // Or use $fillable = ['registration_number', 'phone_number', 'department_id', 'is_voted'];

    // Override to use registration_number as the identifier
    public function getAuthIdentifierName()
    {
        return 'registration_number';
    }

    // Return hashed phone_number as password for authentication
    public function getAuthPassword()
    {
        return $this->phone_number;
    }

    // Hash phone_number when setting it
    //public function setPhoneNumberAttribute($value)
    //{
    //  $this->attributes['phone_number'] = Hash::make($value);
    //}

    // Relationships
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}