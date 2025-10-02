<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EasyGo POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .glass { backdrop-filter: blur(16px); background: rgba(255, 255, 255, 0.1); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); }
    </style>
</head>
<body class="min-h-screen" style="background: linear-gradient(135deg, #a8a9c7 0%, #9394b8 50%, #8586ab 100%);">
    <div class="min-h-screen flex flex-col-reverse lg:flex-row">
        <!-- Left Side - Branding & Features -->
        <div class="lg:w-1/2 flex flex-col justify-center p-4 lg:p-16 text-white">
            <div class="max-w-lg mx-auto lg:mx-0">
                <div class="flex items-center mb-8">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mr-4" style="background: linear-gradient(135deg, #a8a9c7, #8586ab);">
                        <i class="fas fa-cash-register text-2xl text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold">EasyGo POS</h1>
                        <p class="text-white/80">Modern Point of Sale System</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-white/10 backdrop-blur-md border border-white/20 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                            <i class="fas fa-shopping-cart text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Easy Sales</h3>
                            <p class="text-white/90">Quick product search and cash management with receipt printing</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-white/10 backdrop-blur-md border border-white/20 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                            <i class="fas fa-boxes text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Inventory Control</h3>
                            <p class="text-white/90">Track stock levels, manage products, and get low stock alerts</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-white/10 backdrop-blur-md border border-white/20 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                            <i class="fas fa-chart-line text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Business Reports</h3>
                            <p class="text-white/90">Daily, weekly, monthly profit tracking and performance insights</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="lg:w-1/2 flex items-center justify-center p-4 lg:p-8">
            <div class="w-full max-w-md">
                <div class="glass rounded-3xl p-8 shadow-2xl border border-white/20">
                    <div class="text-center mb-8">
                        <div class="w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background: linear-gradient(135deg, #9394b8, #8586ab);">
                            <i class="fas fa-user text-white text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-white mb-2">Welcome Back</h2>
                        <p class="text-white/80">Sign in to your account</p>
                    </div>
        
                    <form method="POST" action="/login" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-white mb-2">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" 
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-300 focus:ring-2 focus:border-transparent backdrop-blur-sm" style="--tw-ring-color: #8586ab;"
                                   placeholder="Enter your email" required>
                            @error('email')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="password" class="block text-sm font-medium text-white mb-2">Password</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" 
                                       class="w-full px-4 py-3 pr-12 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-300 focus:ring-2 focus:border-transparent backdrop-blur-sm" style="--tw-ring-color: #8586ab;"
                                       placeholder="Enter your password" required>
                                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-blue-200 hover:text-white">
                                    <i id="eyeIcon" class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="w-full text-white py-3 rounded-xl transition-all duration-300 font-semibold shadow-lg" style="background: linear-gradient(135deg, #9394b8, #8586ab);" onmouseover="this.style.background='#7a7b9f'" onmouseout="this.style.background='linear-gradient(135deg, #9394b8, #8586ab)'">
                            <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                        </button>
                    </form>
        
                    <div class="mt-6 space-y-4">
                        <div class="text-center">
                            <a href="{{ route('demo') }}" class="inline-flex items-center px-6 py-3 bg-white/10 border border-white/20 rounded-xl text-white hover:bg-white/20 transition-all duration-300 font-medium">
                                <i class="fas fa-rocket mr-2"></i>Try Demo Version
                            </a>
                        </div>
                        <div class="text-center">
                            <div class="inline-flex items-center px-4 py-2 bg-yellow-500/20 border border-yellow-400/30 rounded-lg">
                                <i class="fas fa-crown text-yellow-400 mr-2"></i>
                                <span class="text-white/90 text-sm">Admin: admin@easyg0.com / admin123</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        
    <script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.className = 'fas fa-eye-slash';
        } else {
            passwordInput.type = 'password';
            eyeIcon.className = 'fas fa-eye';
        }
    }
    </script>
</body>
</html>