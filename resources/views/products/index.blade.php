@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
<div class="p-6">
    <!-- Header Section -->
    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-6 mb-6 card-hover">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: #8586ab;">
                    <i class="fas fa-boxes text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-800">Inventory Management</h1>
                    <p class="text-sm lg:text-base text-gray-600">Total Capital in Stock: <span class="font-semibold text-green-600">{{ currency($totalValue) }}</span></p>
                </div>
            </div>
            <a href="{{ route('products.create') }}" class="text-white px-6 py-3 rounded-xl transition-all duration-300 font-semibold shadow-lg" style="background: #8586ab;" onmouseover="this.style.background='#7a7b9f'" onmouseout="this.style.background='#8586ab'">
                <i class="fas fa-plus mr-2"></i>Add Product
            </a>
        </div>
        
        <!-- Search Bar -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" id="productSearch" value="{{ request('search') }}" 
                           placeholder="Search products by name or description..." 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300">
                    <div id="searchResults" class="absolute top-full left-0 right-0 bg-white border border-gray-300 rounded-xl shadow-lg mt-1 hidden max-h-60 overflow-y-auto z-10"></div>
                </div>
                <div class="flex gap-2">
                    @if(request('search'))
                        <a href="{{ route('products.index') }}" class="text-white px-4 py-3 rounded-xl transition-colors" style="background: #8586ab;" onmouseover="this.style.background='#7a7b9f'" onmouseout="this.style.background='#8586ab'">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 overflow-hidden card-hover">
        <div class="overflow-x-auto">
            <table class="w-full min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buying Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Selling Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Value</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Added</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($products as $product)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded mr-4">
                                    @else
                                        <div class="w-12 h-12 bg-gray-200 rounded mr-4 flex items-center justify-center">
                                            <i class="fas fa-box text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium">{{ $product->name }}</p>
                                        @if($product->description)
                                            <p class="text-sm text-gray-600">{{ Str::limit($product->description, 50) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">{{ currency($product->buying_price) }}</td>
                            <td class="px-6 py-4">{{ currency($product->selling_price) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $product->quantity <= 5 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $product->quantity }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ currency($product->total_value) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $product->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" 
                                          onsubmit="return confirm('Are you sure?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

<script>
const products = @json($products->items());
const searchInput = document.getElementById('productSearch');
const resultsDiv = document.getElementById('searchResults');

searchInput.addEventListener('input', function() {
    const query = this.value.toLowerCase().trim();
    
    if (query.length < 2) {
        resultsDiv.classList.add('hidden');
        return;
    }
    
    const filtered = products.filter(product => 
        product.name.toLowerCase().includes(query) || 
        (product.description && product.description.toLowerCase().includes(query))
    ).slice(0, 5);
    
    if (filtered.length > 0) {
        resultsDiv.innerHTML = filtered.map(product => 
            `<div class="p-4 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0 transition-colors" 
                  onclick="selectProduct('${product.name}')">
                <div class="flex items-center">
                    ${product.image ? 
                        `<img src="/storage/${product.image}" alt="${product.name}" class="w-10 h-10 object-cover rounded mr-3">` :
                        `<div class="w-10 h-10 bg-gray-200 rounded mr-3 flex items-center justify-center"><i class="fas fa-box text-gray-400"></i></div>`
                    }
                    <div class="flex-1">
                        <div class="font-semibold text-gray-800">${product.name}</div>
                        <div class="text-sm text-gray-600">${product.description || 'No description'}</div>
                        <div class="text-sm text-blue-600 font-medium">Stock: ${product.quantity} | Price: Shs ${product.selling_price.toLocaleString()}</div>
                    </div>
                </div>
            </div>`
        ).join('');
        resultsDiv.classList.remove('hidden');
    } else {
        resultsDiv.innerHTML = '<div class="p-4 text-gray-500 text-center">No products found</div>';
        resultsDiv.classList.remove('hidden');
    }
});

function selectProduct(name) {
    searchInput.value = name;
    resultsDiv.classList.add('hidden');
    // Trigger search by redirecting
    window.location.href = `{{ route('products.index') }}?search=${encodeURIComponent(name)}`;
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('#productSearch') && !e.target.closest('#searchResults')) {
        resultsDiv.classList.add('hidden');
    }
});

// Handle enter key
searchInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        if (this.value.trim()) {
            window.location.href = `{{ route('products.index') }}?search=${encodeURIComponent(this.value)}`;
        }
    }
});
</script>
@endsection