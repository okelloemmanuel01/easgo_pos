<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SimpleAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.simple-login');
    }

    public function login(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        // Simple hardcoded authentication
        if ($email === 'admin@easyg0.com' && $password === 'admin123') {
            Session::put('user', [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@easyg0.com',
                'role' => 'admin'
            ]);
            return redirect()->route('simple.admin');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        Session::forget('user');
        return redirect()->route('simple.login');
    }

    public function adminDashboard()
    {
        if (!Session::has('user')) {
            return redirect()->route('simple.login');
        }
        
        return view('simple.admin');
    }
}