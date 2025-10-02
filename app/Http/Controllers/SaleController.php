<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->shop->sales()->with('product')
            ->where('created_at', '>=', now()->subMonth());
        
        if ($request->search) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $sales = $query->latest()->paginate(5);
        $products = Auth::user()->shop->products()->where('quantity', '>', 0)->get();
        
        return view('sales.index', compact('sales', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        if ($product->quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Insufficient stock']);
        }

        $totalAmount = $request->quantity * $request->unit_price;
        $profit = ($request->unit_price - $product->buying_price) * $request->quantity;

        $sale = null;
        DB::transaction(function() use ($request, $product, $totalAmount, $profit, &$sale) {
            $sale = Sale::create([
                'product_id' => $request->product_id,
                'shop_id' => Auth::user()->shop->id,
                'quantity' => $request->quantity,
                'unit_price' => $request->unit_price,
                'total_amount' => $totalAmount,
                'profit' => $profit,
            ]);

            $product->decrement('quantity', $request->quantity);
        });

        $cashReceived = $request->cash_received ?? $totalAmount;
        $change = $cashReceived - $totalAmount;
        
        session(['last_sale' => [
            'id' => $sale->id,
            'product_name' => $product->name,
            'product_description' => $product->description,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'total_amount' => $totalAmount,
            'cash_received' => $cashReceived,
            'change' => $change,
            'profit' => $profit,
            'date' => now()->format('M d, Y H:i'),
            'shop' => auth()->user()->shop
        ]]);
        
        return back()->with('success', 'Sale recorded successfully')->with('show_receipt', true);
    }

    public function edit(Sale $sale)
    {
        return view('sales.edit', compact('sale'));
    }

    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $product = $sale->product;
        $oldQuantity = $sale->quantity;
        $newQuantity = $request->quantity;
        $quantityDiff = $newQuantity - $oldQuantity;

        if ($quantityDiff > 0 && $product->quantity < $quantityDiff) {
            return back()->withErrors(['quantity' => 'Insufficient stock']);
        }

        $totalAmount = $newQuantity * $request->unit_price;
        $profit = ($request->unit_price - $product->buying_price) * $newQuantity;

        DB::transaction(function() use ($sale, $request, $product, $totalAmount, $profit, $quantityDiff) {
            $sale->update([
                'quantity' => $request->quantity,
                'unit_price' => $request->unit_price,
                'total_amount' => $totalAmount,
                'profit' => $profit,
            ]);

            $product->decrement('quantity', $quantityDiff);
        });

        return redirect()->route('sales.index')->with('success', 'Sale updated successfully');
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function() use ($sale) {
            $sale->product->increment('quantity', $sale->quantity);
            $sale->delete();
        });

        return back()->with('success', 'Sale deleted successfully');
    }

    public function reports()
    {
        $shop = Auth::user()->shop;
        
        $dailySales = $shop->sales()->whereDate('created_at', today())->sum('profit');
        $weeklySales = $shop->sales()->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('profit');
        $monthlySales = $shop->sales()->whereMonth('created_at', now()->month)->sum('profit');
        $yearlySales = $shop->sales()->whereYear('created_at', now()->year)->sum('profit');
        $totalProfit = $shop->sales()->sum('profit');
        
        return view('sales.reports', compact('dailySales', 'weeklySales', 'monthlySales', 'yearlySales', 'totalProfit'));
    }

    public function profits()
    {
        $shop = Auth::user()->shop;
        $sales = $shop->sales()->with('product')
            ->where('created_at', '>=', now()->subMonth())
            ->latest()->paginate(20);
        
        return view('sales.profits', compact('sales'));
    }
}