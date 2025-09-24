@extends('layouts.app')

@section('title', 'Sales')

@section('content')
<div class="p-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Sales Management</h1>
        <p class="text-gray-600 dark:text-gray-400">Process sales and manage transactions</p>
    </div>
    
    <!-- Quick Sale Form -->
    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 dark:border-gray-700/20 p-8 mb-8 card-hover transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-blue-500 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-shopping-cart text-white text-xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Quick Sale</h2>
                <p class="text-gray-600 dark:text-gray-400">Process customer transactions</p>
            </div>
        </div>
        <form method="POST" action="{{ route('sales.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="saleForm">
            @csrf
            <div>
                <label for="product_search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search Product</label>
                <input type="text" id="product_search" placeholder="Type product name..." 
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400">
                <input type="hidden" id="product_id" name="product_id" required>
                <div id="product_results" class="mt-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg hidden max-h-60 overflow-y-auto"></div>
                @error('product_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Quantity</label>
                <input type="number" id="quantity" name="quantity" min="1" 
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                       required>
                @error('quantity')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="unit_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit Price</label>
                <input type="number" id="unit_price" name="unit_price" step="0.01" min="0" 
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                       required>
                @error('unit_price')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex items-end">
                <button type="button" onclick="showCashModal()" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white py-3 rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-300 font-semibold shadow-lg">
                    <i class="fas fa-check-circle mr-2"></i>
                    Process Sale
                </button>
            </div>
        </form>
    </div>
    

    
    <!-- Sales History -->
    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 dark:border-gray-700/20 card-hover transition-all duration-300">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-history text-white"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white">Sales History</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Recent transactions</p>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Unit Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Profit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                    @foreach($sales as $sale)
                        <tr>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $sale->product->name }}</td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $sale->quantity }}</td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">{{ currency($sale->unit_price) }}</td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">{{ currency($sale->total_amount) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                    {{ currency($sale->profit) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $sale->created_at->format('M d, Y H:i') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <a href="{{ route('sales.edit', $sale) }}" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('sales.destroy', $sale) }}" 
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
        
        @if($sales->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Cash Payment Modal -->
<div id="cashModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <div class="text-center mb-4">
            <h3 class="text-lg font-bold text-blue-600">Cash Payment</h3>
            <p class="text-gray-600">Enter cash received from customer</p>
        </div>
        
        <div class="mb-4">
            <p class="text-sm text-gray-600 mb-2">Total Amount:</p>
            <p id="totalAmount" class="text-2xl font-bold text-green-600 mb-4">Shs 0</p>
            
            <label class="block text-sm font-medium text-gray-700 mb-2">Cash Received:</label>
            <input type="number" id="cashReceived" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-lg" placeholder="0" min="0">
            
            <div class="mt-4 p-3 bg-gray-50 rounded">
                <p class="text-sm text-gray-600">Change:</p>
                <p id="changeAmount" class="text-xl font-bold text-blue-600">Shs 0</p>
            </div>
        </div>
        
        <div class="flex gap-3">
            <button onclick="processSaleWithCash()" class="flex-1 bg-green-600 text-white py-2 rounded hover:bg-green-700">
                <i class="fas fa-check mr-2"></i>Complete Sale
            </button>
            <button onclick="closeCashModal()" class="flex-1 bg-gray-500 text-white py-2 rounded hover:bg-gray-600">
                Cancel
            </button>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
@if(session('show_receipt') && session('last_sale'))
<div id="receiptModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <div class="text-center mb-4">
            <h3 class="text-lg font-bold text-green-600">Sale Completed!</h3>
            <p class="text-gray-600">Would you like to print the receipt?</p>
        </div>
        
        <div id="receiptContent" class="bg-gray-50 p-4 rounded mb-4 text-sm">
            <div class="text-center mb-3">
                @if(session('last_sale.shop.logo'))
                    <img src="{{ asset('storage/' . session('last_sale.shop.logo')) }}" alt="Logo" class="w-16 h-16 mx-auto mb-2 rounded">
                @endif
                <h4 class="font-bold">{{ session('last_sale.shop.name') }}</h4>
                <p>{{ session('last_sale.shop.phone') }}</p>
                <p>{{ session('last_sale.shop.district') }}, {{ session('last_sale.shop.street') }}</p>
                <hr class="my-2">
            </div>
            
            <div class="mb-3">
                <p><strong>Date:</strong> {{ session('last_sale.date') }}</p>
                <p><strong>Receipt #:</strong> {{ session('last_sale.id') }}</p>
            </div>
            
            <div class="mb-3">
                <p><strong>Item:</strong> {{ session('last_sale.product_name') }}</p>
                @if(session('last_sale.product_description'))
                    <p class="text-xs text-gray-600">{{ session('last_sale.product_description') }}</p>
                @endif
                <p><strong>Quantity:</strong> {{ session('last_sale.quantity') }}</p>
                <p><strong>Unit Price:</strong> {{ currency(session('last_sale.unit_price')) }}</p>
                <hr class="my-2">
                <p class="font-bold text-lg">Total: {{ currency(session('last_sale.total_amount')) }}</p>
                <p class="font-bold text-lg">Cash Received: {{ currency(session('last_sale.cash_received')) }}</p>
                <p class="font-bold text-lg">Change: {{ currency(session('last_sale.change')) }}</p>
            </div>
            
            <div class="text-center">
                <p class="text-xs">Thank you for your business!</p>
            </div>
        </div>
        
        <div class="flex gap-3">
            <button onclick="printReceipt()" class="flex-1 bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                <i class="fas fa-print mr-2"></i>Print Receipt
            </button>
            <button onclick="closeModal()" class="flex-1 bg-gray-500 text-white py-2 rounded hover:bg-gray-600">
                Close
            </button>
        </div>
    </div>
</div>
@endif

<script>
const products = @json($products);
const searchInput = document.getElementById('product_search');
const resultsDiv = document.getElementById('product_results');
const productIdInput = document.getElementById('product_id');
const unitPriceInput = document.getElementById('unit_price');

searchInput.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    
    if (query.length < 2) {
        resultsDiv.classList.add('hidden');
        return;
    }
    
    const filtered = products.filter(product => 
        product.name.toLowerCase().includes(query)
    );
    
    if (filtered.length > 0) {
        resultsDiv.innerHTML = filtered.map(product => 
            `<div class="p-4 hover:bg-blue-50 cursor-pointer border-b border-gray-100 transition-colors" 
                  onclick="selectProduct(${product.id}, '${product.name}', ${product.selling_price}, ${product.quantity})">
                <div class="font-semibold text-gray-800">${product.name}</div>
                <div class="text-sm text-gray-600 mt-1">${product.description || 'No description'}</div>
                <div class="text-sm text-blue-600 font-medium mt-2">Stock: ${product.quantity} | Price: Shs ${product.selling_price.toLocaleString()}</div>
            </div>`
        ).join('');
        resultsDiv.classList.remove('hidden');
    } else {
        resultsDiv.innerHTML = '<div class="p-3 text-gray-500">No products found</div>';
        resultsDiv.classList.remove('hidden');
    }
});

function selectProduct(id, name, price, stock) {
    searchInput.value = name;
    productIdInput.value = id;
    unitPriceInput.value = price;
    resultsDiv.classList.add('hidden');
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('#product_search') && !e.target.closest('#product_results')) {
        resultsDiv.classList.add('hidden');
    }
});

function printReceipt() {
    const originalContent = document.body.innerHTML;
    const receiptContent = document.getElementById('receiptContent').innerHTML.replace(/<img[^>]*>/g, '');
    
    document.body.innerHTML = `
        <div style="font-family: monospace; font-size: 12px; margin: 20px;">
            ${receiptContent}
        </div>
    `;
    
    window.print();
    document.body.innerHTML = originalContent;
    closeModal();
}

function closeModal() {
    document.getElementById('receiptModal').style.display = 'none';
}

function showCashModal() {
    const form = document.getElementById('saleForm');
    const quantity = form.quantity.value;
    const unitPrice = form.unit_price.value;
    
    if (!form.product_id.value || !quantity || !unitPrice) {
        alert('Please fill all fields before processing sale');
        return;
    }
    
    const total = quantity * unitPrice;
    document.getElementById('totalAmount').textContent = 'Shs ' + total.toLocaleString();
    document.getElementById('cashReceived').value = '';
    document.getElementById('changeAmount').textContent = 'Shs 0';
    document.getElementById('cashModal').classList.remove('hidden');
}

function closeCashModal() {
    document.getElementById('cashModal').classList.add('hidden');
}

function processSaleWithCash() {
    const cashReceived = parseFloat(document.getElementById('cashReceived').value) || 0;
    const form = document.getElementById('saleForm');
    const total = parseFloat(form.quantity.value) * parseFloat(form.unit_price.value);
    
    if (cashReceived < total) {
        alert('Cash received is less than total amount');
        return;
    }
    
    // Add cash received to form
    const cashInput = document.createElement('input');
    cashInput.type = 'hidden';
    cashInput.name = 'cash_received';
    cashInput.value = cashReceived;
    form.appendChild(cashInput);
    
    form.submit();
}

document.getElementById('cashReceived').addEventListener('input', function() {
    const cashReceived = parseFloat(this.value) || 0;
    const form = document.getElementById('saleForm');
    const quantity = parseFloat(form.quantity.value) || 0;
    const unitPrice = parseFloat(form.unit_price.value) || 0;
    const total = quantity * unitPrice;
    const change = cashReceived - total;
    
    document.getElementById('changeAmount').textContent = 'Shs ' + (change >= 0 ? change.toLocaleString() : '0');
});
</script>
@endsection