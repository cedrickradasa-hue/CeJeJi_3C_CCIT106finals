<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
{
    $guards = empty($guards) ? [null] : $guards;

    foreach ($guards as $guard) {
        if (Auth::guard($guard)->check()) {
            
            // Kung Teacher (web guard) ang naka-login -> Teacher Dashboard
            if ($guard === 'web') {
                return redirect()->route('teacher.dashboard');
            }

            // Kung Student (student guard) ang naka-login -> Student Dashboard
            if ($guard === 'student') {
                return redirect()->route('student.dashboard');
            }
        }
    }

    return $next($request);
}
}