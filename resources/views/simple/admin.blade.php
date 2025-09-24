<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyGo POS - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="bg-blue-800 text-white w-64 min-h-screen p-4">
            <div class="mb-8">
                <h1 class="text-2xl font-bold">EasyGo POS</h1>
                <p class="text-sm opacity-75">Admin Panel</p>
            </div>
            
            <nav class="space-y-2">
                <a href="#" class="flex items-center space-x-3 p-3 rounded bg-blue-700">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700">
                    <i class="fas fa-users"></i>
                    <span>Manage Users</span>
                </a>
                <a href="#" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700">
                    <i class="fas fa-store"></i>
                    <span>Shops</span>
                </a>
            </nav>
            
            <div class="absolute bottom-4 left-4 right-4">
                <form method="POST" action="{{ route('simple.logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 p-3 rounded hover:bg-blue-700 text-left">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 overflow-auto p-6">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
                <p class="text-gray-600">Welcome to EasyGo POS System</p>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <i class="fas fa-store text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Shops</p>
                            <p class="text-2xl font-bold text-gray-900">5</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Active Users</p>
                            <p class="text-2xl font-bold text-gray-900">12</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                            <i class="fas fa-chart-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Sales</p>
                            <p class="text-2xl font-bold text-gray-900">UGX 45,230,000</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                            <i class="fas fa-dollar-sign text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Revenue</p>
                            <p class="text-2xl font-bold text-gray-900">UGX 12,450,000</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- System Features -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">EasyGo POS Features</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="p-4 border rounded-lg">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-store text-blue-600 text-xl mr-3"></i>
                            <h3 class="font-medium">Multi-Shop Management</h3>
                        </div>
                        <p class="text-sm text-gray-600">Manage multiple businesses from one admin panel</p>
                    </div>
                    
                    <div class="p-4 border rounded-lg">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-boxes text-green-600 text-xl mr-3"></i>
                            <h3 class="font-medium">Inventory Management</h3>
                        </div>
                        <p class="text-sm text-gray-600">Track stock levels and manage products</p>
                    </div>
                    
                    <div class="p-4 border rounded-lg">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-cash-register text-purple-600 text-xl mr-3"></i>
                            <h3 class="font-medium">Sales Processing</h3>
                        </div>
                        <p class="text-sm text-gray-600">Process sales with dynamic pricing</p>
                    </div>
                    
                    <div class="p-4 border rounded-lg">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-chart-bar text-yellow-600 text-xl mr-3"></i>
                            <h3 class="font-medium">Profit Reports</h3>
                        </div>
                        <p class="text-sm text-gray-600">Daily, weekly, monthly, yearly reports</p>
                    </div>
                    
                    <div class="p-4 border rounded-lg">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-mobile-alt text-red-600 text-xl mr-3"></i>
                            <h3 class="font-medium">Responsive Design</h3>
                        </div>
                        <p class="text-sm text-gray-600">Works on desktop and mobile devices</p>
                    </div>
                    
                    <div class="p-4 border rounded-lg">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-search text-indigo-600 text-xl mr-3"></i>
                            <h3 class="font-medium">Product Search</h3>
                        </div>
                        <p class="text-sm text-gray-600">Quick product search during sales</p>
                    </div>
                </div>
            </div>
            
            <!-- Demo Notice -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                    <div>
                        <h3 class="font-medium text-blue-800">Demo Mode</h3>
                        <p class="text-sm text-blue-600">This is a demonstration of the EasyGo POS system. In production, this would connect to a database for full functionality.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>