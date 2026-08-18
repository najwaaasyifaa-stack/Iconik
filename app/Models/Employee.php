<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'email',
        'position',
        'department',
        'address',
        'status',
    ];
    public function user()
    {
        return $this->hasOne(User::class);
    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
