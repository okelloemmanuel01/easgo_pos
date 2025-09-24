<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Shop;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class DemoController extends Controller
{
    public function index()
    {
        return view('demo.index');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
        ]);

        // Check if user already exists
        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser) {
            Auth::login($existingUser);
            return redirect()->route('dashboard')->with('success', 'Welcome back to your demo account!');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('demo123'),
            'role' => 'shop_owner',
            'is_demo' => true,
        ]);

        $shop = Shop::create([
            'user_id' => $user->id,
            'name' => $request->name . "'s Demo Shop",
            'phone' => '0700000000',
            'district' => 'Demo District',
            'street' => 'Demo Street',
            'business_type' => 'Demo Business',
        ]);

        // Create demo products
        $demoProducts = [
            ['name' => 'Coca Cola', 'description' => '500ml bottle', 'buying_price' => 1500, 'selling_price' => 2000, 'quantity' => 50],
            ['name' => 'Bread', 'description' => 'Fresh white bread', 'buying_price' => 2000, 'selling_price' => 3000, 'quantity' => 30],
            ['name' => 'Milk', 'description' => '1 liter packet', 'buying_price' => 3000, 'selling_price' => 4000, 'quantity' => 25],
        ];

        foreach ($demoProducts as $productData) {
            Product::create(array_merge($productData, ['shop_id' => $shop->id]));
        }

        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Demo account created successfully!');
    }
}