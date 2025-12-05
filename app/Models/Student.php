<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // IMPORTANT CHANGE
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    // Use the 'student' guard
    protected $guard = 'student';

    protected $fillable = [
        'student_id',
        'name',
        'block',
        'password', // Added password to fillable
        'attendance_status',
        'attendance_date',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}