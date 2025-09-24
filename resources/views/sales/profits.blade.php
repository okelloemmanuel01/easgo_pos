@extends('layouts.app')

@section('title', 'Sales Profits')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Sales Profits</h1>
        <p class="text-gray-600">View profit made on each sale</p>
    </div>
    
    <!-- Profits Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Individual Sale Profits</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Sale</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Profit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Margin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($sales as $sale)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $sale->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $sale->product->name }}</p>
                                    @if($sale->product->description)
                                        <p class="text-sm text-gray-500">{{ $sale->product->description }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $sale->quantity }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ currency($sale->unit_price) }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ currency($sale->total_amount) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium {{ $sale->profit > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ currency($sale->profit) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $margin = $sale->total_amount > 0 ? ($sale->profit / $sale->total_amount) * 100 : 0;
                                @endphp
                                <span class="text-sm {{ $margin > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($margin, 1) }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No sales found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($sales->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>
@endsection