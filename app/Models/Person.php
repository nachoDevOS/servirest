<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistersUserEvents;

class Person extends Model
{
    use HasFactory, RegistersUserEvents, SoftDeletes;

    protected $fillable = [
        'ci', 'first_name', 'middle_name', 'paternal_surname', 'maternal_surname',
        'birth_date', 'email', 'country_code', 'phone', 'address', 'gender', 'image', 'status',
        'registerUser_id', 'registerRole', 'deleteUser_id', 'deleteRole', 'deleteObservation',
    ];

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->paternal_surname} {$this->maternal_surname}");
    }
}
