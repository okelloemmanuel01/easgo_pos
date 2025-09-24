<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Auto-freeze demo accounts after 7 days
            if ($user->is_demo && $user->created_at->diffInDays(now()) >= 7 && $user->status !== 'frozen') {
                $user->update(['status' => 'frozen']);
            }
            
            if (($user->status ?? 'active') === 'frozen') {
                Auth::logout();
                $message = $user->is_demo ? 
                    'Your demo account has expired after 7 days. Please create a new demo account.' :
                    'Your account has been frozen. Please contact administrator.';
                    
                return redirect()->route('login')->withErrors(['email' => $message]);
            }
        }

        return $next($request);
    }
}