<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EasyGo POS')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .glass { backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.1); }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .dark-mode-toggle {
            position: relative;
            width: 60px;
            height: 30px;
            background: linear-gradient(45deg, #fbbf24, #f59e0b);
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .dark-mode-toggle.dark {
            background: linear-gradient(45deg, #1e293b, #334155);
        }
        .dark-mode-toggle::before {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background: white;
            border-radius: 50%;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        .dark-mode-toggle.dark::before {
            transform: translateX(30px);
            background: #f1f5f9;
        }
        .theme-icon {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            transition: all 0.3s ease;
        }
        .sun-icon {
            left: 8px;
            color: #fbbf24;
            opacity: 1;
        }
        .moon-icon {
            right: 8px;
            color: #64748b;
            opacity: 0.5;
        }
        .dark-mode-toggle.dark .sun-icon {
            opacity: 0.5;
        }
        .dark-mode-toggle.dark .moon-icon {
            opacity: 1;
            color: #e2e8f0;
        }
        @media (max-width: 768px) {
            .mobile-sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
            .mobile-sidebar.open { transform: translateX(0); }
            .dark-mode-toggle {
                width: 50px;
                height: 25px;
            }
            .dark-mode-toggle::before {
                width: 19px;
                height: 19px;
            }
            .dark-mode-toggle.dark::before {
                transform: translateX(25px);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    @php
        $theme = auth()->user()->theme ?? 'purple';
        $themeColors = [
            'blue' => 'bg-[#8586ab]',
            'green' => 'bg-[#8586ab]', 
            'purple' => 'bg-[#8586ab]',
            'red' => 'bg-[#8586ab]',
            'indigo' => 'bg-[#8586ab]',
            'pink' => 'bg-[#8586ab]'
        ];
    @endphp
    @auth
        @if(!request()->routeIs('shop.setup'))
            <div class="flex h-screen relative">
                <!-- Mobile Menu Button -->
                <button onclick="toggleMobileMenu()" class="md:hidden fixed top-4 left-4 z-50 text-white p-3 rounded-lg shadow-lg" style="background: #8586ab;">
                    <i class="fas fa-bars"></i>
                </button>
                
                <!-- Sidebar -->
                <div id="sidebar" class="{{ $themeColors[$theme] }} text-white w-64 min-h-screen p-4 shadow-2xl backdrop-blur-sm bg-opacity-95 mobile-sidebar md:translate-x-0 fixed md:relative z-40">
                    <div class="mb-8 text-center">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-cash-register text-2xl"></i>
                        </div>
                        <h1 class="text-2xl font-bold">EasyGo POS</h1>
                        @if(auth()->user()->shop)
                            <p class="text-sm opacity-75">{{ auth()->user()->shop->name }}</p>
                        @else
                            <p class="text-sm opacity-75">Modern Point of Sale</p>
                        @endif
                    </div>
                    
                    <nav class="space-y-2">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-black/20' : '' }}" onmouseover="this.style.backgroundColor='rgba(0,0,0,0.2)'" onmouseout="this.style.backgroundColor='{{ request()->routeIs('admin.dashboard') ? 'rgba(0,0,0,0.2)' : 'transparent' }}'">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 p-3 rounded transition-colors {{ request()->routeIs('dashboard') ? 'bg-black/20' : '' }}" style="--hover-bg: rgba(0,0,0,0.2);" onmouseover="this.style.backgroundColor='rgba(0,0,0,0.2)'" onmouseout="this.style.backgroundColor='{{ request()->routeIs('dashboard') ? 'rgba(0,0,0,0.2)' : 'transparent' }}'">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('products.index') }}" class="flex items-center space-x-3 p-3 rounded transition-colors {{ request()->routeIs('products.*') ? 'bg-black/20' : '' }}" onmouseover="this.style.backgroundColor='rgba(0,0,0,0.2)'" onmouseout="this.style.backgroundColor='{{ request()->routeIs('products.*') ? 'rgba(0,0,0,0.2)' : 'transparent' }}'">
                                <i class="fas fa-boxes"></i>
                                <span>Inventory</span>
                            </a>
                            <a href="{{ route('sales.index') }}" class="flex items-center space-x-3 p-3 rounded transition-colors {{ request()->routeIs('sales.*') ? 'bg-black/20' : '' }}" onmouseover="this.style.backgroundColor='rgba(0,0,0,0.2)'" onmouseout="this.style.backgroundColor='{{ request()->routeIs('sales.*') ? 'rgba(0,0,0,0.2)' : 'transparent' }}'">
                                <i class="fas fa-cash-register"></i>
                                <span>Sales</span>
                            </a>
                            <a href="{{ route('sales.reports') }}" class="flex items-center space-x-3 p-3 rounded transition-colors {{ request()->routeIs('sales.reports') ? 'bg-black/20' : '' }}" onmouseover="this.style.backgroundColor='rgba(0,0,0,0.2)'" onmouseout="this.style.backgroundColor='{{ request()->routeIs('sales.reports') ? 'rgba(0,0,0,0.2)' : 'transparent' }}'">
                                <i class="fas fa-chart-line"></i>
                                <span>Reports</span>
                            </a>
                            <a href="{{ route('sales.profits') }}" class="flex items-center space-x-3 p-3 rounded transition-colors {{ request()->routeIs('sales.profits') ? 'bg-black/20' : '' }}" onmouseover="this.style.backgroundColor='rgba(0,0,0,0.2)'" onmouseout="this.style.backgroundColor='{{ request()->routeIs('sales.profits') ? 'rgba(0,0,0,0.2)' : 'transparent' }}'">
                                <i class="fas fa-coins"></i>
                                <span>Profits</span>
                            </a>
                            <a href="{{ route('shop.profile') }}" class="flex items-center space-x-3 p-3 rounded transition-colors {{ request()->routeIs('shop.profile') ? 'bg-black/20' : '' }}" onmouseover="this.style.backgroundColor='rgba(0,0,0,0.2)'" onmouseout="this.style.backgroundColor='{{ request()->routeIs('shop.profile') ? 'rgba(0,0,0,0.2)' : 'transparent' }}'">
                                <i class="fas fa-store"></i>
                                <span>Profile</span>
                            </a>
                        @endif
                    </nav>
                    
                    <div class="absolute bottom-4 left-4 right-4 space-y-3">
                        <div class="text-center text-xs text-white/70 border-t border-white/20 pt-3">
                            <p class="font-semibold">Code-Div</p>
                            <p>codediv29@gmail.com</p>
                            <p>0762910601</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center space-x-3 p-3 rounded transition-colors text-left" onmouseover="this.style.backgroundColor='rgba(0,0,0,0.2)'" onmouseout="this.style.backgroundColor='transparent'">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Main Content -->
                <div class="flex-1 overflow-auto md:ml-0 pt-16 md:pt-0">
                    @yield('content')
                </div>
            </div>
        @else
            @yield('content')
        @endif
    @else
        @yield('content')
    @endauth
    
    @if(session('success'))
        <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded shadow-lg z-50">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded shadow-lg z-50">
            {{ session('error') }}
        </div>
    @endif
    
    <script>
        setTimeout(() => {
            const alerts = document.querySelectorAll('.fixed.top-4.right-4');
            alerts.forEach(alert => alert.remove());
        }, 3000);
        
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const menuButton = e.target.closest('button[onclick="toggleMobileMenu()"]');
            
            if (!sidebar.contains(e.target) && !menuButton && window.innerWidth < 768) {
                sidebar.classList.remove('open');
            }
        });
    </script>
</body>
</html>