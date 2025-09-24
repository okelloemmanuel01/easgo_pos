@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}</p>
        </div>
        
        <!-- Theme Selector for Users -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg border border-white/20 p-4">
            <form method="POST" action="{{ route('user.theme') }}" class="flex items-center gap-3">
                @csrf
                <label class="text-sm font-medium text-gray-700">Theme:</label>
                <select name="theme" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="blue" {{ (auth()->user()->theme ?? 'blue') == 'blue' ? 'selected' : '' }}>Blue</option>
                    <option value="green" {{ (auth()->user()->theme ?? 'blue') == 'green' ? 'selected' : '' }}>Green</option>
                    <option value="purple" {{ (auth()->user()->theme ?? 'blue') == 'purple' ? 'selected' : '' }}>Purple</option>
                    <option value="red" {{ (auth()->user()->theme ?? 'blue') == 'red' ? 'selected' : '' }}>Red</option>
                    <option value="indigo" {{ (auth()->user()->theme ?? 'blue') == 'indigo' ? 'selected' : '' }}>Indigo</option>
                    <option value="pink" {{ (auth()->user()->theme ?? 'blue') == 'pink' ? 'selected' : '' }}>Pink</option>
                </select>
            </form>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 lg:gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-4 lg:p-6">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-boxes text-lg lg:text-xl"></i>
                </div>
                <div class="ml-3 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Total Products</p>
                    <p class="text-lg lg:text-2xl font-bold text-gray-900">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 lg:p-6">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-cubes text-lg lg:text-xl"></i>
                </div>
                <div class="ml-3 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Total Stock</p>
                    <p class="text-lg lg:text-2xl font-bold text-gray-900">{{ $totalStock }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 lg:p-6">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-dollar-sign text-lg lg:text-xl"></i>
                </div>
                <div class="ml-3 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Capital in Stock</p>
                    <p class="text-lg lg:text-2xl font-bold text-gray-900">{{ currency($totalCapital) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 lg:p-6">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-cash-register text-lg lg:text-xl"></i>
                </div>
                <div class="ml-3 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Today's Sales</p>
                    <p class="text-lg lg:text-2xl font-bold text-gray-900">{{ currency($todaysSales) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 lg:p-6">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-chart-line text-lg lg:text-xl"></i>
                </div>
                <div class="ml-3 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Today's Profit</p>
                    <p class="text-lg lg:text-2xl font-bold text-gray-900">{{ currency($todaysProfit) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 lg:p-6">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-indigo-100 text-indigo-600">
                    <i class="fas fa-coins text-lg lg:text-xl"></i>
                </div>
                <div class="ml-3 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Total Profit</p>
                    <p class="text-lg lg:text-2xl font-bold text-gray-900">{{ currency($totalProfit) }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Sale Section -->
    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-4 lg:p-8 mb-8 card-hover">
        <div class="flex items-center mb-4 lg:mb-6">
            <div class="w-10 h-10 lg:w-12 lg:h-12 bg-gradient-to-r from-green-400 to-blue-500 rounded-xl flex items-center justify-center mr-3 lg:mr-4">
                <i class="fas fa-shopping-cart text-white text-lg lg:text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl lg:text-2xl font-bold text-gray-800">Quick Sale</h2>
                <p class="text-sm lg:text-base text-gray-600">Process customer transactions</p>
            </div>
        </div>
        
        <form method="POST" action="{{ route('sales.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="dashboardSaleForm">
            @csrf
            <div>
                <label for="dashboard_product_search" class="block text-sm font-medium text-gray-700 mb-2">Search Product</label>
                <input type="text" id="dashboard_product_search" placeholder="Type product name..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <input type="hidden" id="dashboard_product_id" name="product_id" required>
                <div id="dashboard_product_results" class="mt-2 bg-white border border-gray-300 rounded-lg shadow-lg hidden max-h-60 overflow-y-auto"></div>
            </div>
            
            <div>
                <label for="dashboard_quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                <input type="number" id="dashboard_quantity" name="quantity" min="1" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       required>
            </div>
            
            <div>
                <label for="dashboard_unit_price" class="block text-sm font-medium text-gray-700 mb-2">Unit Price</label>
                <input type="number" id="dashboard_unit_price" name="unit_price" step="0.01" min="0" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       required>
            </div>
            
            <div class="flex items-end">
                <button type="button" onclick="showDashboardCashModal()" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white py-3 rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-300 font-semibold shadow-lg">
                    <i class="fas fa-check-circle mr-2"></i>
                    Process Sale
                </button>
            </div>
        </form>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Sales -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 lg:p-6 border-b border-gray-200">
                <h2 class="text-lg lg:text-xl font-semibold text-gray-800">Recent Sales</h2>
            </div>
            <div class="p-4 lg:p-6">
                @if($recentSales->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentSales as $sale)
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-medium">{{ $sale->product->name }}</p>
                                    @if($sale->product->description)
                                        <p class="text-xs text-gray-500">{{ Str::limit($sale->product->description, 30) }}</p>
                                    @endif
                                    <p class="text-sm text-gray-600">Qty: {{ $sale->quantity }} × {{ currency($sale->unit_price) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium">{{ currency($sale->total_amount) }}</p>
                                    <p class="text-sm text-gray-600">{{ $sale->created_at->format('M d, H:i') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No sales recorded yet</p>
                @endif
            </div>
        </div>
        
        <!-- Low Stock Alert -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 lg:p-6 border-b border-gray-200">
                <h2 class="text-lg lg:text-xl font-semibold text-gray-800">Low Stock Alert</h2>
            </div>
            <div class="p-4 lg:p-6">
                @if($lowStockProducts->count() > 0)
                    <div class="space-y-4">
                        @foreach($lowStockProducts as $product)
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-medium">{{ $product->name }}</p>
                                    <p class="text-sm text-red-600">Only {{ $product->quantity }} left</p>
                                </div>
                                <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">All products are well stocked</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Cash Payment Modal -->
<div id="dashboardCashModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <div class="text-center mb-4">
            <h3 class="text-lg font-bold text-blue-600">Cash Payment</h3>
            <p class="text-gray-600">Enter cash received from customer</p>
        </div>
        
        <div class="mb-4">
            <p class="text-sm text-gray-600 mb-2">Total Amount:</p>
            <p id="dashboardTotalAmount" class="text-2xl font-bold text-green-600 mb-4">Shs 0</p>
            
            <label class="block text-sm font-medium text-gray-700 mb-2">Cash Received:</label>
            <input type="number" id="dashboardCashReceived" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-lg" placeholder="0" min="0">
            
            <div class="mt-4 p-3 bg-gray-50 rounded">
                <p class="text-sm text-gray-600">Change:</p>
                <p id="dashboardChangeAmount" class="text-xl font-bold text-blue-600">Shs 0</p>
            </div>
        </div>
        
        <div class="flex gap-3">
            <button onclick="processDashboardSaleWithCash()" class="flex-1 bg-green-600 text-white py-2 rounded hover:bg-green-700">
                <i class="fas fa-check mr-2"></i>Complete Sale
            </button>
            <button onclick="closeDashboardCashModal()" class="flex-1 bg-gray-500 text-white py-2 rounded hover:bg-gray-600">
                Cancel
            </button>
        </div>
    </div>
</div>

<!-- Dashboard Receipt Modal -->
@if(session('show_receipt') && session('last_sale'))
<div id="dashboardReceiptModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <div class="text-center mb-4">
            <h3 class="text-lg font-bold text-green-600">Sale Completed!</h3>
            <p class="text-gray-600">Would you like to print the receipt?</p>
        </div>
        
        <div id="dashboardReceiptContent" class="bg-gray-50 p-4 rounded mb-4 text-sm">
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
            <button onclick="printDashboardReceipt()" class="flex-1 bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                <i class="fas fa-print mr-2"></i>Print Receipt
            </button>
            <button onclick="closeDashboardReceiptModal()" class="flex-1 bg-gray-500 text-white py-2 rounded hover:bg-gray-600">
                Close
            </button>
        </div>
    </div>
</div>
@endif

<script>
const dashboardProducts = @json($products);
const dashboardSearchInput = document.getElementById('dashboard_product_search');
const dashboardResultsDiv = document.getElementById('dashboard_product_results');
const dashboardProductIdInput = document.getElementById('dashboard_product_id');
const dashboardUnitPriceInput = document.getElementById('dashboard_unit_price');

dashboardSearchInput.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    
    if (query.length < 2) {
        dashboardResultsDiv.classList.add('hidden');
        return;
    }
    
    const filtered = dashboardProducts.filter(product => 
        product.name.toLowerCase().includes(query)
    );
    
    if (filtered.length > 0) {
        dashboardResultsDiv.innerHTML = filtered.map(product => 
            `<div class="p-4 hover:bg-blue-50 cursor-pointer border-b border-gray-100 transition-colors" 
                  onclick="selectDashboardProduct(${product.id}, '${product.name}', ${product.selling_price}, ${product.quantity})">
                <div class="font-semibold text-gray-800">${product.name}</div>
                <div class="text-sm text-gray-600 mt-1">${product.description || 'No description'}</div>
                <div class="text-sm text-blue-600 font-medium mt-2">Stock: ${product.quantity} | Price: Shs ${product.selling_price.toLocaleString()}</div>
            </div>`
        ).join('');
        dashboardResultsDiv.classList.remove('hidden');
    } else {
        dashboardResultsDiv.innerHTML = '<div class="p-3 text-gray-500">No products found</div>';
        dashboardResultsDiv.classList.remove('hidden');
    }
});

function selectDashboardProduct(id, name, price, stock) {
    dashboardSearchInput.value = name;
    dashboardProductIdInput.value = id;
    dashboardUnitPriceInput.value = price;
    dashboardResultsDiv.classList.add('hidden');
}

function showDashboardCashModal() {
    const form = document.getElementById('dashboardSaleForm');
    const quantity = form.quantity.value;
    const unitPrice = form.unit_price.value;
    
    if (!form.product_id.value || !quantity || !unitPrice) {
        alert('Please fill all fields before processing sale');
        return;
    }
    
    const total = quantity * unitPrice;
    document.getElementById('dashboardTotalAmount').textContent = 'Shs ' + total.toLocaleString();
    document.getElementById('dashboardCashReceived').value = '';
    document.getElementById('dashboardChangeAmount').textContent = 'Shs 0';
    document.getElementById('dashboardCashModal').classList.remove('hidden');
}

function closeDashboardCashModal() {
    document.getElementById('dashboardCashModal').classList.add('hidden');
}

function processDashboardSaleWithCash() {
    const cashReceived = parseFloat(document.getElementById('dashboardCashReceived').value) || 0;
    const form = document.getElementById('dashboardSaleForm');
    const total = parseFloat(form.quantity.value) * parseFloat(form.unit_price.value);
    
    if (cashReceived < total) {
        alert('Cash received is less than total amount');
        return;
    }
    
    const cashInput = document.createElement('input');
    cashInput.type = 'hidden';
    cashInput.name = 'cash_received';
    cashInput.value = cashReceived;
    form.appendChild(cashInput);
    
    form.submit();
}

document.getElementById('dashboardCashReceived').addEventListener('input', function() {
    const cashReceived = parseFloat(this.value) || 0;
    const form = document.getElementById('dashboardSaleForm');
    const quantity = parseFloat(form.quantity.value) || 0;
    const unitPrice = parseFloat(form.unit_price.value) || 0;
    const total = quantity * unitPrice;
    const change = cashReceived - total;
    
    document.getElementById('dashboardChangeAmount').textContent = 'Shs ' + (change >= 0 ? change.toLocaleString() : '0');
});

function printDashboardReceipt() {
    const originalContent = document.body.innerHTML;
    const receiptContent = document.getElementById('dashboardReceiptContent').innerHTML.replace(/<img[^>]*>/g, '');
    
    document.body.innerHTML = `
        <div style="font-family: monospace; font-size: 12px; margin: 20px;">
            ${receiptContent}
        </div>
    `;
    
    window.print();
    document.body.innerHTML = originalContent;
    closeDashboardReceiptModal();
}

function closeDashboardReceiptModal() {
    document.getElementById('dashboardReceiptModal').style.display = 'none';
}
</script>
@endsection