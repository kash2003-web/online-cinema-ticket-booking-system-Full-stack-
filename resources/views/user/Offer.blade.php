@extends('user.component.layout')

@section('content')

    <!-- Hero Section -->
    <section class="relative h-[90vh] overflow-hidden">
        <!-- Video Background -->
        <div class="absolute inset-0 w-full h-full">
            <video autoplay muted loop playsinline class="w-full h-full object-cover opacity -z-10">
                <source src="{{ asset('videos/offer-bg.mp4') }}" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-black/60"></div>
        </div>
        
        <!-- Content -->
        <div class="container h-full relative z-10 flex items-center">
            <div class="w-full text-center px-4">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 animate__animated animate__fadeInDown">
                    Exclusive Movie Deals & Offers
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 mb-8 animate__animated animate__fadeInUp animate__delay-1s">
                    Save big on your favorite movies and premium cinema experiences
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4 animate__animated animate__fadeInUp animate__delay-2s">
                    <a href="#deals" class="px-8 py-4 bg-red-600 text-white rounded-full font-medium hover:bg-red-700 transition duration-300 hover:shadow-lg hover:-translate-y-1">
                        View Deals
                    </a>
                    <a href="#trailers" class="px-8 py-4 border border-white text-white rounded-full font-medium hover:bg-white hover:text-gray-900 transition duration-300 hover:shadow-lg hover:-translate-y-1">
                        Watch Trailers
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Deals Section -->
    <section id="deals" class="py-16 bg-gray-900">
        <div class="container px-4 mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                    Hot Deals This Week
                </h2>
                <p class="text-gray-400 max-w-2xl mx-auto">
                    Grab these amazing offers before they expire! Limited time only.
                </p>
            </div>

            <div class="flex flex-col items-center lg:items-stretch lg:flex-row justify-center gap-8 max-w-6xl mx-auto">
                <!-- Deal Card 1 -->
                <div class="w-full max-w-md bg-gray-800 rounded-xl overflow-hidden shadow-xl transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl border border-gray-700">
                    <div class="relative py-6 text-center bg-gradient-to-r from-red-600 to-red-800">
                        <div class="absolute -top-3 -right-3 bg-yellow-400 text-gray-900 px-3 py-1 rounded-full font-bold text-xs">
                            SAVE 50%
                        </div>
                        <h4 class="text-white text-xl font-bold">Premium Monthly</h4>
                        <p class="text-white/80 text-sm">Most Popular Choice</p>
                    </div>
                    <div class="p-6 text-center">
                        <div class="mb-6">
                            <span class="text-gray-400 line-through">$19.99</span>
                            <h2 class="text-white text-4xl font-bold my-2">
                                $9.99<small class="text-gray-400 text-lg">/month</small>
                            </h2>
                        </div>
                        <ul class="space-y-3 text-gray-300 mb-8 text-left">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Unlimited HD Movies</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>4K Ultra HD Quality</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Watch on 4 Devices</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Download for Offline</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>No Advertisements</span>
                            </li>
                        </ul>
                        <button class="w-full py-3 bg-red-600 text-white rounded-full font-medium hover:bg-red-700 transition duration-300">
                            <i class="fas fa-star mr-2"></i>Get This Deal
                        </button>
                        <p class="text-yellow-400 text-sm mt-3">
                            <i class="fas fa-clock mr-1"></i> Expires in 5 days
                        </p>
                    </div>
                </div>

                <!-- Deal Card 2 -->
                <div class="w-full max-w-md bg-gray-800 rounded-xl overflow-hidden shadow-xl transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl border border-gray-700 transform scale-105 z-10">
                    <div class="relative py-6 text-center bg-gradient-to-r from-green-600 to-green-800">
                        <div class="absolute -top-3 -right-3 bg-yellow-400 text-gray-900 px-3 py-1 rounded-full font-bold text-xs">
                            SAVE 70%
                        </div>
                        <h4 class="text-white text-xl font-bold">Annual Plan</h4>
                        <p class="text-white/80 text-sm">Best Value</p>
                    </div>
                    <div class="p-6 text-center">
                        <div class="mb-6">
                            <span class="text-gray-400 line-through">$199.99</span>
                            <h2 class="text-white text-4xl font-bold my-2">
                                $59.99<small class="text-gray-400 text-lg">/year</small>
                            </h2>
                        </div>
                        <ul class="space-y-3 text-gray-300 mb-8 text-left">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Everything in Premium</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Early Access to New Movies</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Exclusive Content</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Priority Customer Support</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Free Movie Tickets (2/month)</span>
                            </li>
                        </ul>
                        <button class="w-full py-3 bg-green-600 text-white rounded-full font-medium hover:bg-green-700 transition duration-300">
                            <i class="fas fa-crown mr-2"></i>Get Best Deal
                        </button>
                        <p class="text-yellow-400 text-sm mt-3">
                            <i class="fas fa-bolt mr-1"></i> Limited Time Offer
                        </p>
                    </div>
                </div>

                <!-- Deal Card 3 -->
                <div class="w-full max-w-md bg-gray-800 rounded-xl overflow-hidden shadow-xl transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl border border-gray-700">
                    <div class="relative py-6 text-center bg-gradient-to-r from-blue-600 to-blue-800">
                        <div class="absolute -top-3 -right-3 bg-yellow-400 text-gray-900 px-3 py-1 rounded-full font-bold text-xs">
                            NEW
                        </div>
                        <h4 class="text-white text-xl font-bold">Family Pack</h4>
                        <p class="text-white/80 text-sm">For Everyone</p>
                    </div>
                    <div class="p-6 text-center">
                        <div class="mb-6">
                            <span class="text-gray-400 line-through">$39.99</span>
                            <h2 class="text-white text-4xl font-bold my-2">
                                $24.99<small class="text-gray-400 text-lg">/month</small>
                            </h2>
                        </div>
                        <ul class="space-y-3 text-gray-300 mb-8 text-left">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>6 Individual Profiles</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Parental Controls</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Kids Safe Content</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Watch on 6 Devices</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                <span>Family Movie Nights</span>
                            </li>
                        </ul>
                        <button class="w-full py-3 bg-blue-600 text-white rounded-full font-medium hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-users mr-2"></i>Perfect for Families
                        </button>
                        <p class="text-blue-300 text-sm mt-3">
                            <i class="fas fa-gift mr-1"></i> New Launch Special
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Movie Trailers Section -->
    <section id="trailers" class="py-16 bg-gray-800">
        <div class="container px-4 mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                    Featured Trailers
                </h2>
                <p class="text-gray-400 max-w-2xl mx-auto">
                    Check out the latest movie trailers coming soon to HKFlix
                </p>
            </div>

            <div class="flex justify-center">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl">
                    <!-- Trailer 1 -->
                    <div class="bg-gray-900 rounded-lg overflow-hidden shadow-lg border border-gray-700 transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <div class="relative pb-[56.25%]">
                            <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <div class="p-4">
                            <h5 class="text-white text-lg font-medium mb-2">Action Adventure 2023</h5>
                            <div class="flex justify-between items-center">
                                <span class="bg-red-600 text-white px-2 py-1 rounded text-xs font-bold">New Release</span>
                                <span class="text-gray-400 text-sm">Coming June 30</span>
                            </div>
                        </div>
                    </div>

                    <!-- Trailer 2 -->
                    <div class="bg-gray-900 rounded-lg overflow-hidden shadow-lg border border-gray-700 transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <div class="relative pb-[56.25%]">
                            <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.youtube.com/embed/9ix7TUGVYIo" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <div class="p-4">
                            <h5 class="text-white text-lg font-medium mb-2">Sci-Fi Blockbuster</h5>
                            <div class="flex justify-between items-center">
                                <span class="bg-blue-600 text-white px-2 py-1 rounded text-xs font-bold">Exclusive</span>
                                <span class="text-gray-400 text-sm">Coming July 15</span>
                            </div>
                        </div>
                    </div>

                    <!-- Trailer 3 -->
                    <div class="bg-gray-900 rounded-lg overflow-hidden shadow-lg border border-gray-700 transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <div class="relative pb-[56.25%]">
                            <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.youtube.com/embed/JfVOs4VSpmA" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <div class="p-4">
                            <h5 class="text-white text-lg font-medium mb-2">Animated Feature</h5>
                            <div class="flex justify-between items-center">
                                <span class="bg-green-600 text-white px-2 py-1 rounded text-xs font-bold">Family</span>
                                <span class="text-gray-400 text-sm">Coming August 5</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rest of your sections remain the same -->
    <!-- Special Promotions, Testimonials, FAQ, and Call to Action sections -->
    <!-- ... -->

    <!-- Custom JS -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('navbar-menu');
            menu.classList.toggle('hidden');
        });

        // FAQ toggle functionality
        document.querySelectorAll('.faq-toggle').forEach(button => {
            button.addEventListener('click', () => {
                const content = button.nextElementSibling;
                const icon = button.querySelector('svg');
                
                // Toggle content
                content.classList.toggle('hidden');
                
                // Toggle icon rotation
                if (content.classList.contains('hidden')) {
                    icon.classList.remove('rotate-180');
                } else {
                    icon.classList.add('rotate-180');
                }
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.classList.add('py-2');
                navbar.classList.remove('py-4');
            } else {
                navbar.classList.add('py-4');
                navbar.classList.remove('py-2');
            }
        });

        // Animate elements when they come into view
        const animateOnScroll = function() {
            const elements = document.querySelectorAll('.deal-card, .promo-card, .testimonial-card');
            
            elements.forEach((element) => {
                const elementPosition = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (elementPosition < windowHeight - 100) {
                    element.classList.add('animate__animated', 'animate__fadeInUp');
                }
            });
        };

        window.addEventListener('scroll', animateOnScroll);
        animateOnScroll(); // Run once on page load
    </script>
@endsection