<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        // Kukunin ang student na naka-login
        $student = Auth::guard('student')->user();

        // Ipapasa sa view
        return view('student.dashboard', compact('student'));
    }

    public function attendance()
    {
        // Ganun din sa attendance page
        $student = Auth::guard('student')->user();

        return view('student.attendance', compact('student'));
    }
}