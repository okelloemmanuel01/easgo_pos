@extends('layouts.app')

@section('title', 'Sales Reports')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Sales Reports</h1>
        <p class="text-gray-600">Track your business performance</p>
    </div>
    
    <!-- Profit Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 lg:gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full text-white" style="background: #8586ab;">
                    <i class="fas fa-calendar-day text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Daily Profit</p>
                    <p class="text-2xl font-bold text-gray-900">{{ currency($dailySales) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full text-white" style="background: #8586ab;">
                    <i class="fas fa-calendar-week text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Weekly Profit</p>
                    <p class="text-2xl font-bold text-gray-900">{{ currency($weeklySales) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full text-white" style="background: #8586ab;">
                    <i class="fas fa-calendar-alt text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Monthly Profit</p>
                    <p class="text-2xl font-bold text-gray-900">{{ currency($monthlySales) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full text-white" style="background: #8586ab;">
                    <i class="fas fa-calendar text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Yearly Profit</p>
                    <p class="text-2xl font-bold text-gray-900">{{ currency($yearlySales) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full text-white" style="background: #8586ab;">
                    <i class="fas fa-coins text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Profit</p>
                    <p class="text-2xl font-bold text-gray-900">{{ currency($totalProfit) }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Performance Insights -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Performance Overview</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Best performing period:</span>
                    <span class="font-medium">
                        @if($yearlySales >= $monthlySales && $yearlySales >= $weeklySales && $yearlySales >= $dailySales)
                            This Year
                        @elseif($monthlySales >= $weeklySales && $monthlySales >= $dailySales)
                            This Month
                        @elseif($weeklySales >= $dailySales)
                            This Week
                        @else
                            Today
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Average daily profit:</span>
                    <span class="font-medium">{{ currency($monthlySales / 30) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Growth trend:</span>
                    <span class="font-medium text-green-600">
                        @if($weeklySales > ($monthlySales / 4))
                            ↗ Increasing
                        @else
                            → Stable
                        @endif
                    </span>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('sales.index') }}" class="block w-full text-white text-center py-3 rounded-lg" style="background: #8586ab;" onmouseover="this.style.background='#7a7b9f'" onmouseout="this.style.background='#8586ab'">
                    <i class="fas fa-plus mr-2"></i>Make New Sale
                </a>
                <a href="{{ route('products.index') }}" class="block w-full text-white text-center py-3 rounded-lg" style="background: #8586ab;" onmouseover="this.style.background='#7a7b9f'" onmouseout="this.style.background='#8586ab'">
                    <i class="fas fa-boxes mr-2"></i>Manage Inventory
                </a>
                <a href="{{ route('products.create') }}" class="block w-full text-white text-center py-3 rounded-lg" style="background: #8586ab;" onmouseover="this.style.background='#7a7b9f'" onmouseout="this.style.background='#8586ab'">
                    <i class="fas fa-plus-circle mr-2"></i>Add New Product
                </a>
            </div>
        </div>
    </div>
</div>
@endsection