<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // if (Auth::user()->role_id == 2) {
        //     return redirect()->route('trainer');
        // }

        // if (Auth::user()->role_id == 3) {
        //     return redirect()->route('student');
        // }

        if (Auth::user()->role_id == 1) {
            return $next($request);
        } 
        else {
            return redirect()->route('dashboard'); // Redirecting same dashboard when user try to access another dashboard by typing in the URL
        }
    }
}
