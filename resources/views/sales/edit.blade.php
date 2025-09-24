@extends('layouts.app')

@section('title', 'Edit Sale')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Sale</h1>
        <p class="text-gray-600">Modify sale transaction</p>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('sales.update', $sale) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Product</label>
                    <input type="text" value="{{ $sale->product->name }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100"
                           readonly>
                </div>
                
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $sale->quantity) }}" 
                           min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('quantity')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="unit_price" class="block text-sm font-medium text-gray-700 mb-2">Unit Price</label>
                    <input type="number" id="unit_price" name="unit_price" value="{{ old('unit_price', $sale->unit_price) }}" 
                           step="0.01" min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('unit_price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-medium mb-2">Sale Summary</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Original Total:</span>
                        <span class="font-medium">{{ currency($sale->total_amount) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Original Profit:</span>
                        <span class="font-medium">{{ currency($sale->profit) }}</span>
                    </div>
                </div>
            </div>
            
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    Update Sale
                </button>
                <a href="{{ route('sales.index') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection