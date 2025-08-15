<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HKFlix - Movies</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(229, 9, 20, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(229, 9, 20, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(229, 9, 20, 0); }
        }
        .animate-pulse { animation: pulse 2s infinite; }
        .dropdown:hover .dropdown-menu {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 font-sans">
    <!-- Navigation -->
    <nav class="navbar fixed top-0 left-0 w-full bg-gray-800/90 backdrop-blur-md z-50 transition-all duration-300 shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home')}}" class="text-2xl font-bold text-red-600 animate__animated animate__fadeInLeft">
                    <i class="fas fa-film mr-2 text-yellow-400"></i>HKFlix
                </a>
        
                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-300 hover:text-white focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
        
                <!-- Desktop menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <div class="flex space-x-6">
                        <a href="{{ route('home')}}" class="nav-link px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600/10 hover:text-white transition duration-300">
                            <i class="fas fa-home mr-1"></i> Home
                        </a>
                        <a href="{{ route('movie')}}" class="nav-link px-3 py-2 rounded-md text-sm font-medium bg-red-600/20 text-white">
                            <i class="fas fa-ticket-alt mr-1"></i> Movies
                        </a>
                        <a href="{{ route('booking')}}" class="nav-link px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600/10 hover:text-white transition duration-300">
                            <i class="fas fa-calendar-alt mr-1"></i> Booking
                        </a>
                        <a href="{{ route('offer')}}" class="nav-link px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600/10 hover:text-white transition duration-300">
                            <i class="fas fa-tags mr-1"></i> Deals
                        </a>
                        <a href="{{ route('about')}}" class="nav-link px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600/10 hover:text-white transition duration-300">
                            <i class="fas fa-info-circle mr-1"></i> About Us
                        </a>
                    </div>
        
                    <!-- Contact dropdown -->
                    <div class="relative dropdown">
                        <button id="contact-dropdown-button" class="flex items-center px-3 py-2 border border-yellow-400 text-yellow-400 rounded-md text-sm font-medium hover:bg-yellow-400 hover:text-gray-900 transition duration-300">
                            <i class="fas fa-envelope mr-1"></i> Contact Us
                        </button>
                        <div id="contact-dropdown-menu" class="dropdown-menu absolute right-0 mt-2 w-48 bg-gray-800 rounded-md shadow-lg py-1 z-50 hidden">
                            <a href="{{ route('contact')}}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-red-600 hover:text-white transition duration-300">
                                <i class="fas fa-phone text-red-500 mr-2"></i>Contact
                            </a>
                            <a href="{{ route('FAQ')}}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-red-600 hover:text-white transition duration-300">
                                <i class="fas fa-question-circle text-blue-400 mr-2"></i>FAQ
                            </a>
                            <a href="privacy.html" class="block px-4 py-2 text-sm text-gray-300 hover:bg-red-600 hover:text-white transition duration-300">
                                <i class="fas fa-shield-alt text-green-500 mr-2"></i>Privacy Policy
                            </a>
                        </div>
                    </div>
                    
                             <!-- Authentication links -->
                    @if (Route::has('login'))
                        <div class="flex space-x-4">
                            @auth
                                <div class="relative dropdown">
                                    <button id="user-dropdown-button" class="flex items-center px-3 py-2 border border-gray-300 text-gray-300 rounded-md text-sm font-medium hover:bg-gray-700 hover:text-white transition duration-300">
                                    <span>{{ Auth::user()->name }}</span>
                                    <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                    </button>
                                    <div id="user-dropdown-menu" class="dropdown-menu absolute right-0 mt-2 w-48 bg-gray-800 rounded-md shadow-lg py-1 z-50 hidden">
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-red-600 hover:text-white transition duration-300">
                                            <i class="fas fa-user mr-2"></i> Profile
                                        </a>


                                        <!-- logout button -->
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-gray-300 hover:bg-red-600 hover:text-white transition duration-300">
                                                <i class="fas fa-sign-out-alt mr-2"></i> Log Out
                                            </button>
                                        </form>

                                        
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="px-4 py-2 border border-gray-300 text-gray-300 rounded-md text-sm font-medium hover:bg-gray-700 hover:text-white transition duration-300">
                                    <i class="fas fa-sign-in-alt mr-1"></i> Login
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-medium hover:bg-red-700 transition duration-300 animate-pulse">
                                        <i class="fas fa-user-plus mr-1"></i> Register
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        
            <!-- Mobile menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-gray-800 px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home')}}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                    <i class="fas fa-home mr-2"></i> Home
                </a>
                <a href="{{ route('home')}}" class="block px-3 py-2 rounded-md text-base font-medium bg-red-600 text-white">
                    <i class="fas fa-ticket-alt mr-2"></i> Movies
                </a>
                <a href="{{ route('booking')}}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                    <i class="fas fa-calendar-alt mr-2"></i> Booking
                </a>
                <a href="{{ route('offer')}}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                    <i class="fas fa-tags mr-2"></i> Deals
                </a>
                <a href="{{ route('about')}}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                    <i class="fas fa-info-circle mr-2"></i> About Us
                </a>
                
                <!-- Mobile contact dropdown -->
                <div class="relative">
                    <button id="mobile-contact-button" class="w-full text-left px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                        <i class="fas fa-envelope mr-2"></i> Contact Us
                    </button>
                    <div id="mobile-contact-menu" class="hidden pl-6 mt-1 space-y-1">
                        <a href="{{ route('contact')}}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                            <i class="fas fa-phone text-red-500 mr-2"></i> Contact
                        </a>
                        <a href="{{ route('FAQ')}}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                            <i class="fas fa-question-circle text-blue-400 mr-2"></i> FAQ
                        </a>
                        <a href="privacy.html" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                            <i class="fas fa-shield-alt text-green-500 mr-2"></i> Privacy Policy
                        </a>
                    </div>
                </div>
                
                @if (Route::has('login'))
                    <div class="pt-4 border-t border-gray-700">
                        @auth
                            <div class="space-y-1">
                                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                                    <i class="fas fa-user mr-2"></i> Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-red-600 hover:text-white">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Log Out
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="flex space-x-4">
                            <a href="{{ route('login') }}" class="w-full px-4 py-2 border border-gray-300 text-gray-300 rounded-md text-base font-medium text-center hover:bg-gray-700 hover:text-white">
                                <i class="fas fa-sign-in-alt mr-1"></i> Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="w-full px-4 py-2 bg-red-600 text-white rounded-md text-base font-medium text-center hover:bg-red-700 animate-pulse">
                                    <i class="fas fa-user-plus mr-1"></i> Register
                                </a>
                            @endif
                            </div>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <main class="py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 pt-12 pb-6 border-t border-gray-700">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h5 class="text-xl font-bold text-white mb-4">HKFlix</h5>
                    <p class="text-gray-400">Your premier destination for online cinema ticket booking and management. Experience movies like never before with our state-of-the-art theaters and exclusive offers.</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300" title="Facebook">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300" title="Twitter">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300" title="Instagram">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300" title="YouTube">
                            <i class="fab fa-youtube text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300" title="LinkedIn">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h5 class="text-xl font-bold text-white mb-4">Quick Links</h5>
                    <ul class="space-y-2">
                        <li><a href="home.html" class="text-gray-400 hover:text-white transition duration-300"><i class="fas fa-chevron-right text-xs mr-2 text-red-600"></i>Home</a></li>
                        <li><a href="movies.html" class="text-gray-400 hover:text-white transition duration-300"><i class="fas fa-chevron-right text-xs mr-2 text-red-600"></i>Movies</a></li>
                        <li><a href="booking.html" class="text-gray-400 hover:text-white transition duration-300"><i class="fas fa-chevron-right text-xs mr-2 text-red-600"></i>Booking</a></li>
                        <li><a href="offers.html" class="text-gray-400 hover:text-white transition duration-300"><i class="fas fa-chevron-right text-xs mr-2 text-red-600"></i>Deals</a></li>
                        <li><a href="about.html" class="text-gray-400 hover:text-white transition duration-300"><i class="fas fa-chevron-right text-xs mr-2 text-red-600"></i>About Us</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h5 class="text-xl font-bold text-white mb-4">Contact Us</h5>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-red-600"></i>
                            <span>123 Cinema Street, Colombo 01</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-3 text-green-500"></i>
                            <span>+94 11 234 5678</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-blue-400"></i>
                            <span>info@hkflix.com</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock mr-3 text-yellow-400"></i>
                            <span>Open daily: 9:00 AM - 11:00 PM</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div>
                    <h5 class="text-xl font-bold text-white mb-4">Newsletter</h5>
                    <p class="text-gray-400 mb-4">Subscribe to get updates on new movies, special offers, and events.</p>
                    <form class="mb-3">
                        <div class="flex">
                            <input type="email" class="flex-grow px-4 py-2 bg-gray-700 border border-gray-600 rounded-l-md text-white focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Your Email" required>
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-r-md hover:bg-red-700 transition duration-300">
                                Subscribe
                            </button>
                        </div>
                    </form>
                    <small class="text-gray-500">We'll never share your email with anyone else.</small>
                </div>
            </div>
            
            <hr class="border-gray-700 my-6">
            
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 mb-4 md:mb-0">&copy; 2023 HKFlix. All rights reserved.</p>
                <div class="flex space-x-4">
                    <a href="privacy.html" class="text-gray-400 hover:text-white transition duration-300">Privacy Policy</a>
                    <a href="terms.html" class="text-gray-400 hover:text-white transition duration-300">Terms of Service</a>
                    <a href="faq.html" class="text-gray-400 hover:text-white transition duration-300">FAQ</a>
                </div>
            </div>
        </div>
    </footer>

        <!-- JavaScript for toggle menus -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Contact dropdown (desktop)
    const contactDropdownButton = document.getElementById('contact-dropdown-button');
    const contactDropdownMenu = document.getElementById('contact-dropdown-menu');
    
    if (contactDropdownButton && contactDropdownMenu) {
        contactDropdownButton.addEventListener('click', function(e) {
            e.stopPropagation();
            contactDropdownMenu.classList.toggle('hidden');
        });
    }

    // Mobile contact dropdown
    const mobileContactButton = document.getElementById('mobile-contact-button');
    const mobileContactMenu = document.getElementById('mobile-contact-menu');
    
    if (mobileContactButton && mobileContactMenu) {
        mobileContactButton.addEventListener('click', function(e) {
            e.stopPropagation();
            mobileContactMenu.classList.toggle('hidden');
        });
    }

    // User dropdown
    const userDropdownButton = document.getElementById('user-dropdown-button');
    const userDropdownMenu = document.getElementById('user-dropdown-menu');
    
    if (userDropdownButton && userDropdownMenu) {
        userDropdownButton.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdownMenu.classList.toggle('hidden');
        });
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function() {
        if (contactDropdownMenu && !contactDropdownMenu.classList.contains('hidden')) {
            contactDropdownMenu.classList.add('hidden');
        }
        if (userDropdownMenu && !userDropdownMenu.classList.contains('hidden')) {
            userDropdownMenu.classList.add('hidden');
        }
    });

    // Prevent dropdown menus from closing when clicking inside them
    const dropdownMenus = document.querySelectorAll('.dropdown-menu');
    dropdownMenus.forEach(menu => {
        menu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });

    // Mobile contact menu click handler
    if (mobileContactMenu) {
        mobileContactMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
});
</script>
</body>
</html>