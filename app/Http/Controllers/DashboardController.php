<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $shop = Auth::user()->shop;
        
        $totalProducts = $shop->products()->count();
        $totalStock = $shop->products()->sum('quantity');
        $totalCapital = $shop->products()->sum(\DB::raw('quantity * buying_price'));
        $todaysSales = $shop->sales()->whereDate('created_at', today())->sum('total_amount');
        $todaysProfit = $shop->sales()->whereDate('created_at', today())->sum('profit');
        $totalProfit = $shop->sales()->sum('profit');
        
        $recentSales = $shop->sales()->with('product')->latest()->take(5)->get();
        $lowStockProducts = $shop->products()->where('quantity', '<=', 5)->get();
        $products = $shop->products()->where('quantity', '>', 0)->get();
        
        return view('dashboard', compact(
            'totalProducts', 'totalStock', 'totalCapital', 
            'todaysSales', 'todaysProfit', 'totalProfit', 'recentSales', 'lowStockProducts', 'products'
        ));
    }

    public function updateTheme(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:blue,green,purple,red,indigo,pink'
        ]);

        auth()->user()->update(['theme' => $request->theme]);
        
        return back()->with('success', 'Theme updated successfully');
    }

}