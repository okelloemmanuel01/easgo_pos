<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Auto-freeze demo accounts after 7 days
            if ($user->is_demo && $user->created_at->diffInDays(now()) >= 7 && $user->status !== 'frozen') {
                $user->update(['status' => 'frozen']);
            }
            
            // Check if account is frozen
            if (($user->status ?? 'active') === 'frozen') {
                Auth::logout();
                $message = $user->is_demo ? 
                    'Your demo account has expired after 7 days. Please create a new demo account.' :
                    'Your account has been frozen. Please contact administrator.';
                    
                return back()->withErrors(['email' => $message]);
            }
            
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            
            if ($user->first_login) {
                return redirect()->route('shop.setup');
            }
            
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}