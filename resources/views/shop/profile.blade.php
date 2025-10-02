@extends('layouts.app')

@section('title', 'Shop Profile')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Shop Profile</h1>
        <p class="text-gray-600">Manage your shop information</p>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('shop.profile') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Shop Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $shop->name) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $shop->phone) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="district" class="block text-sm font-medium text-gray-700 mb-2">District</label>
                    <input type="text" id="district" name="district" value="{{ old('district', $shop->district) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('district')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="street" class="block text-sm font-medium text-gray-700 mb-2">Street Name</label>
                    <input type="text" id="street" name="street" value="{{ old('street', $shop->street) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('street')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="business_type" class="block text-sm font-medium text-gray-700 mb-2">Business Type</label>
                    <input type="text" id="business_type" name="business_type" value="{{ old('business_type', $shop->business_type) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('business_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Business Logo</label>
                    @if($shop->logo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $shop->logo) }}" alt="Current Logo" class="w-20 h-20 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" id="logo" name="logo" accept="image/*"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('logo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <button type="submit" class="text-white px-6 py-3 rounded-lg transition duration-200" style="background: #8586ab;" onmouseover="this.style.background='#7a7b9f'" onmouseout="this.style.background='#8586ab'">
                Update Profile
            </button>
        </form>
    </div>
</div>
@endsection