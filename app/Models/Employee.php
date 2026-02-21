<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
    'employee_pin',
    'first_name',
    'middle_initial',
    'last_name',
    'name_extension',
    'position',
    'employment_status',
    'sup_first_name',
    'sup_middle_initial',
    'sup_last_name',
    'sup_name_extension'
    ];

    public function biometricLogs()
    {
        return $this->hasMany(BiometricLog::class);
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_initial} {$this->last_name} {$this->name_extension}");
    }

    public function getSupervisorFullNameAttribute()
    {
        return trim("{$this->sup_first_name} {$this->sup_middle_initial} {$this->sup_last_name} {$this->sup_name_extension}");
    }
}