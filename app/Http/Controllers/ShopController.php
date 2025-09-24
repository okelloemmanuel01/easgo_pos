<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    public function setup()
    {
        return view('shop.setup');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'district' => 'required|string|max:255',
            'street' => 'required|string|max:255',
            'business_type' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        Shop::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'district' => $request->district,
            'street' => $request->street,
            'business_type' => $request->business_type,
            'logo' => $logoPath,
            'user_id' => Auth::id(),
        ]);

        Auth::user()->update(['first_login' => false]);

        return redirect()->route('dashboard')->with('success', 'Shop setup completed');
    }

    public function profile()
    {
        $shop = Auth::user()->shop;
        return view('shop.profile', compact('shop'));
    }

    public function updateProfile(Request $request)
    {
        $shop = Auth::user()->shop;
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'district' => 'required|string|max:255',
            'street' => 'required|string|max:255',
            'business_type' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'phone', 'district', 'street', 'business_type']);

        if ($request->hasFile('logo')) {
            if ($shop->logo) {
                Storage::disk('public')->delete($shop->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $shop->update($data);

        return back()->with('success', 'Profile updated successfully');
    }
}