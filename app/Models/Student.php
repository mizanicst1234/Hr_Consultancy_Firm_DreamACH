<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guard = 'student';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'university',
        'department',
        'semester',
        'city',
        'country',
        'address',
        'status',
        'image',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}
