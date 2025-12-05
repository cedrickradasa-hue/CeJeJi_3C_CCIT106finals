<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Create the Teacher Account
        // Login: Teacher1 / 12345
        User::create([
            'name' => 'Main Teacher',
            'email' => 'Teacher1', // Username is 'Teacher1'
            'password' => Hash::make('12345'),
        ]);

        // 2. Create the Student Account
        // Login: 231002938 / 12345
        // This simulates a student that the Teacher has already added.
        Student::create([
            'student_id' => '231002938', // This is their Login Username
            'name' => 'Jimuel Baal',
            'block' => 'BSIT-2C',
            'password' => Hash::make('12345'), // Default password
            'attendance_status' => 'Present',
            'attendance_date' => now(),
        ]);
    }
}