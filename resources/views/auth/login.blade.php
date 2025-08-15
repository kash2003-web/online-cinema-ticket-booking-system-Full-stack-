<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HKFlix - Login</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(229, 9, 20, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(229, 9, 20, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(229, 9, 20, 0); }
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .animate-pulse { animation: pulse 2s infinite; }
        .animate-float { animation: float 3s ease-in-out infinite; }
        .gradient-text {
            background: linear-gradient(90deg, #e50914, #f5f5f1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .login-card {
            transform-style: preserve-3d;
            perspective: 1000px;
        }
        .login-form {
            transform: translateZ(20px);
            transition: all 0.3s ease;
        }
        .input-field:focus {
            box-shadow: 0 0 0 2px rgba(229, 9, 20, 0.5);
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 font-sans">
    <!-- Background elements -->
    <div class="fixed inset-0 overflow-hidden opacity-20">
        <div class="absolute top-1/4 left-1/4 w-32 h-32 rounded-full bg-red-600 blur-3xl opacity-30 animate-float"></div>
        <div class="absolute bottom-1/3 right-1/4 w-40 h-40 rounded-full bg-red-900 blur-3xl opacity-20 animate-float" style="animation-delay: 1s;"></div>
        <div class="absolute top-2/3 right-1/3 w-24 h-24 rounded-full bg-gray-600 blur-3xl opacity-20 animate-float" style="animation-delay: 2s;"></div>
    </div>

    <main class="min-h-screen flex items-center justify-center px-4 py-20 relative z-10">
        <div class="w-full max-w-md login-card">
            <div class="relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-red-600 to-red-900 rounded-xl blur opacity-75"></div>
                <div class="relative bg-gray-800 rounded-xl shadow-2xl overflow-hidden">
                    <div class="bg-gradient-to-r from-red-600 to-red-800 py-5 px-6">
                        <h2 class="text-2xl font-bold text-white text-center">
                            <i class="fas fa-sign-in-alt mr-2"></i> Member Login
                        </h2>
                    </div>
                    
                    <div class="login-form p-6">
                        <form method="POST" action="{{ route('login') }}" class="space-y-6">
                            @csrf

                            <!-- Email Address -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-300 mb-1">{{ __('Email') }}</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                        class="input-field bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-red-500 focus:border-red-500 block w-full pl-10 p-2.5 transition duration-300"
                                        placeholder="your@email.com">
                                </div>
                                @error('email')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-300 mb-1">{{ __('Password') }}</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-gray-400"></i>
                                    </div>
                                    <input id="password" type="password" name="password" required autocomplete="current-password"
                                        class="input-field bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-red-500 focus:border-red-500 block w-full pl-10 p-2.5 transition duration-300"
                                        placeholder="••••••••">
                                </div>
                                @error('password')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Remember Me -->
                            <div class="flex items-center">
                                <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 bg-gray-700 border-gray-600 focus:ring-red-500 rounded">
                                <label for="remember_me" class="ml-2 text-sm text-gray-300">{{ __('Remember me') }}</label>
                            </div>

                            <div class="flex items-center justify-between">
                                @if (Route::has('password.request'))
                                    <a class="text-sm text-red-400 hover:text-red-300 transition duration-300" href="{{ route('password.request') }}">
                                        {{ __('Forgot your password?') }}
                                    </a>
                                @endif

                                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-red-600 to-red-800 hover:from-red-700 hover:to-red-900 text-white font-medium rounded-md transition-all duration-300 transform hover:scale-105 shadow-lg">
                                    {{ __('Log in') }} <i class="fas fa-arrow-right ml-1"></i>
                                </button>
                            </div>
<!-- 
                            <div class="relative flex items-center py-4">
                                <div class="flex-grow border-t border-gray-600"></div>
                                <span class="flex-shrink mx-4 text-gray-400 text-sm">OR CONTINUE WITH</span>
                                <div class="flex-grow border-t border-gray-600"></div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <a href="#" class="flex items-center justify-center py-2.5 px-4 bg-gray-700 hover:bg-gray-600 rounded-lg transition-all duration-300 transform hover:scale-[1.02]">
                                    <i class="fab fa-google text-red-500 mr-2"></i>
                                    <span>Google</span>
                                </a>
                                <a href="#" class="flex items-center justify-center py-2.5 px-4 bg-gray-700 hover:bg-gray-600 rounded-lg transition-all duration-300 transform hover:scale-[1.02]">
                                    <i class="fab fa-facebook-f text-blue-500 mr-2"></i>
                                    <span>Facebook</span>
                                </a>
                            </div> -->
                        </form>

                        <div class="mt-6 text-center text-sm text-gray-400">
                            Don't have an account? <a href="/register" class="text-red-400 hover:text-red-300 font-medium transition duration-300">Sign up</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
                
                const icon = mobileMenuButton.querySelector('i');
                if (mobileMenu.classList.contains('hidden')) {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                } else {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                }
            });

            // Add focus effects to input fields
            const inputFields = document.querySelectorAll('.input-field');
            inputFields.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.querySelector('i').classList.add('text-red-400');
                });
                input.addEventListener('blur', function() {
                    this.parentElement.querySelector('i').classList.remove('text-red-400');
                });
            });
        });
    </script>
</body>
</html>