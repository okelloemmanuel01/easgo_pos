<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::where('role', 'shop_owner')->with('shop')->get();
        return view('admin.dashboard', compact('users'));
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => explode('@', $request->email)[0],
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'shop_owner',
        ]);

        // Store password in session to show to admin
        session(['user_passwords.' . $user->id => $request->password]);

        return back()->with('success', 'User created successfully');
    }

    public function deleteUser(User $user)
    {
        if ($user->role !== 'admin') {
            $user->delete();
            return back()->with('success', 'User deleted successfully');
        }
        
        return back()->with('error', 'Cannot delete admin user');
    }

    public function updateTheme(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:blue,green,purple,red,indigo,pink'
        ]);

        auth()->user()->update(['theme' => $request->theme]);
        
        return back()->with('success', 'Theme updated successfully');
    }


    public function freezeUser(User $user)
    {
        if ($user->role === 'admin') {
            return back()->withErrors(['error' => 'Cannot freeze admin user']);
        }
        
        $currentStatus = $user->status ?? 'active';
        $newStatus = $currentStatus === 'active' ? 'frozen' : 'active';
        $user->update(['status' => $newStatus]);
        
        $statusText = $newStatus === 'active' ? 'activated' : 'frozen';
        
        return back()->with('success', "User account {$statusText} successfully");
    }

    public function resetPassword(User $user)
    {
        if ($user->role === 'admin') {
            return back()->withErrors(['error' => 'Cannot reset admin password']);
        }
        
        $newPassword = 'reset' . rand(1000, 9999);
        $user->update(['password' => Hash::make($newPassword)]);
        
        return back()->with('success', "Password reset to: {$newPassword}");
    }
}