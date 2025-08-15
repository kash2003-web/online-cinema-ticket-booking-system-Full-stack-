<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HKFlix - Register</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(229, 9, 20, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(229, 9, 20, 0); }
            100% { box-shadow: 0 0 0 0 rgba(229, 9, 20, 0); }
        }
        .gradient-text {
            background: linear-gradient(90deg, #e50914, #f5f5f1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .input-field:focus {
            box-shadow: 0 0 0 2px rgba(229, 9, 20, 0.5);
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        .animate-pulse {
            animation: pulse 2s infinite;
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 font-sans min-h-screen flex items-center justify-center">
    <!-- Background elements -->
    <div class="fixed inset-0 overflow-hidden opacity-20 z-0">
        <div class="absolute top-1/4 left-1/4 w-32 h-32 rounded-full bg-red-600 blur-3xl opacity-30 animate-float"></div>
        <div class="absolute bottom-1/3 right-1/4 w-40 h-40 rounded-full bg-red-900 blur-3xl opacity-20 animate-float" style="animation-delay: 1s;"></div>
        <div class="absolute top-2/3 right-1/3 w-24 h-24 rounded-full bg-gray-600 blur-3xl opacity-20 animate-float" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative z-10 w-full max-w-md px-4">
        <div class="bg-gray-800/90 backdrop-blur-lg rounded-xl shadow-2xl overflow-hidden border border-gray-700">
            <div class="bg-gradient-to-r from-red-600 to-red-800 py-5 px-6">
                <h2 class="text-2xl font-bold text-white text-center">
                    <i class="fas fa-sign-in-alt mr-2"></i> Member Register
                </h2>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" class="p-6 space-y-5">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-1 flex items-center">
                        <i class="fas fa-user mr-2 text-red-400"></i> {{ __('Full Name') }}
                    </label>
                    <div class="relative">
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                            class="input-field w-full bg-gray-700 border border-gray-600 text-white rounded-lg focus:ring-red-500 focus:border-red-500 p-2.5 pl-10 transition duration-300"
                            placeholder="John Doe">
                    </div>
                    @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1 flex items-center">
                        <i class="fas fa-envelope mr-2 text-red-400"></i> {{ __('Email Address') }}
                    </label>
                    <div class="relative">
                        <input id="email" type="email" name="email" :value="old('email')" required autocomplete="email"
                            class="input-field w-full bg-gray-700 border border-gray-600 text-white rounded-lg focus:ring-red-500 focus:border-red-500 p-2.5 pl-10 transition duration-300"
                            placeholder="your@email.com">
                    </div>
                    @error('email')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1 flex items-center">
                        <i class="fas fa-lock mr-2 text-red-400"></i> {{ __('Password') }}
                    </label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            class="input-field w-full bg-gray-700 border border-gray-600 text-white rounded-lg focus:ring-red-500 focus:border-red-500 p-2.5 pl-10 transition duration-300"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1 flex items-center">
                        <i class="fas fa-lock mr-2 text-red-400"></i> {{ __('Confirm Password') }}
                    </label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                            class="input-field w-full bg-gray-700 border border-gray-600 text-white rounded-lg focus:ring-red-500 focus:border-red-500 p-2.5 pl-10 transition duration-300"
                            placeholder="••••••••">
                    </div>
                    @error('password_confirmation')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-red-600 to-red-800 hover:from-red-700 hover:to-red-900 text-white font-medium rounded-lg transition-all duration-300 transform hover:scale-[1.02] shadow-lg animate-pulse">
                        {{ __('Create Account') }} <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                </div>

                <div class="text-center text-sm text-gray-400 pt-2">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-red-400 hover:text-red-300 font-medium transition duration-300 ml-1">
                        {{ __('Sign In') }}
                    </a>
                </div>

                <div class="relative flex items-center py-4">
                    <div class="flex-grow border-t border-gray-600"></div>
                    <span class="flex-shrink mx-4 text-gray-400 text-sm">OR</span>
                    <div class="flex-grow border-t border-gray-600"></div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <a href="#" class="flex items-center justify-center py-2.5 px-4 bg-gray-700 hover:bg-gray-600 rounded-lg transition-all duration-300">
                        <i class="fab fa-google text-red-500 mr-2"></i>
                        <span>Google</span>
                    </a>
                    <a href="#" class="flex items-center justify-center py-2.5 px-4 bg-gray-700 hover:bg-gray-600 rounded-lg transition-all duration-300">
                        <i class="fab fa-facebook-f text-blue-500 mr-2"></i>
                        <span>Facebook</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add focus effects to input fields
        document.addEventListener('DOMContentLoaded', function() {
            const inputFields = document.querySelectorAll('.input-field');
            inputFields.forEach(input => {
                const icon = input.previousElementSibling.querySelector('i');
                
                input.addEventListener('focus', function() {
                    icon.classList.add('text-red-500');
                    this.parentElement.querySelector('i').classList.add('text-red-500');
                });
                
                input.addEventListener('blur', function() {
                    icon.classList.remove('text-red-500');
                    this.parentElement.querySelector('i').classList.remove('text-red-500');
                });
            });
        });
    </script>
</body>
</html>