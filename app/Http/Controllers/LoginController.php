<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Show the Login Form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle the Login Logic
    public function login(Request $request)
    {
        // 1. Validate Input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role' => 'required|in:teacher,student', // Must select a role
        ]);

        $credentials = ['password' => $request->password];

        // 2. Check Role & Login
        if ($request->role == 'teacher') {
            
            // ✅ IMPORTANT: Logout student guard first to prevent session conflict
            Auth::guard('student')->logout(); 

            // Teachers use 'email' for login (mapped from username input)
            $credentials['email'] = $request->username;

            // Attempt Login using 'web' guard (for Teachers/Users)
            if (Auth::guard('web')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('teacher.dashboard');
            }

        } else {
            
            // ✅ IMPORTANT: Logout teacher guard first to prevent session conflict
            Auth::guard('web')->logout();

            // Students use 'student_id' for login
            $credentials['student_id'] = $request->username;

            // Attempt Login using 'student' guard
            if (Auth::guard('student')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('student.dashboard');
            }
        }

        // 3. Login Failed
        return back()->with('error', 'Invalid credentials or incorrect role selected.');
    }

    // Handle Logout
    public function logout(Request $request)
    {
        // Logout BOTH guards to be safe
        Auth::guard('web')->logout();
        Auth::guard('student')->logout();

        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}