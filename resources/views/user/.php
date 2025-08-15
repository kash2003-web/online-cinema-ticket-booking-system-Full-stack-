@extends('user.component.layout')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-[500px] overflow-hidden flex items-center justify-center text-center text-white bg-gradient-to-br from-indigo-900 to-purple-800">
        <div class="absolute inset-0 opacity-20 z-0">
            <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                 alt="Cinema background" 
                 class="w-full h-full object-cover"
                 loading="lazy">
        </div>
        <div class="relative z-10 max-w-4xl px-5">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-5 animate__animated animate__fadeInDown">Privacy Policy & Terms</h1>
            <p class="text-xl md:text-2xl mb-6 animate__animated animate__fadeInUp animate__delay-300ms">Your privacy and security are our top priorities</p>
            <div class="bg-white text-gray-900 px-6 py-3 rounded-full inline-flex items-center animate__animated animate__fadeInUp animate__delay-1s shadow-md">
                <i class="fas fa-shield-alt mr-2 text-indigo-600"></i>Last Updated: December 2024
            </div>
        </div>
    </section>

    <!-- Terms Section -->
    <section class="py-16 bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="bg-gray-800 rounded-xl overflow-hidden shadow-2xl hover:shadow-3xl transition-all duration-300 hover:-translate-y-1">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-6 px-8 text-center">
                        <h2 class="text-2xl md:text-3xl font-bold mb-2">
                            <i class="fas fa-file-contract mr-3"></i>Terms & Conditions
                        </h2>
                        <p>Updated terms for our streaming service</p>
                    </div>
                    <div class="p-6 md:p-10">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Account & Service Usage -->
                            <div class="term-card bg-indigo-900/10 border border-indigo-500/30 rounded-lg p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                                <h3 class="text-xl font-bold mb-4 text-white flex items-center">
                                    <i class="fas fa-user-check mr-3 text-indigo-400"></i>
                                    Account & Service Usage
                                </h3>
                                <ul class="space-y-3 text-gray-300">
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>You must be 18+ to create an account</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Provide accurate information during registration</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Keep your login credentials secure</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>One account per person - sharing not permitted</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Report unauthorized access immediately</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <!-- Billing & Payments -->
                            <div class="term-card bg-blue-900/10 border border-blue-500/30 rounded-lg p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                                <h3 class="text-xl font-bold mb-4 text-white flex items-center">
                                    <i class="fas fa-credit-card mr-3 text-blue-400"></i>
                                    Billing & Payments
                                </h3>
                                <ul class="space-y-3 text-gray-300">
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Subscription fees billed monthly/annually</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Automatic renewal unless cancelled</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>30-day money-back guarantee</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>No refunds for partial billing periods</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Price changes with 30-day notice</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <!-- Prohibited Activities -->
                            <div class="term-card bg-red-900/10 border border-red-500/30 rounded-lg p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                                <h3 class="text-xl font-bold mb-4 text-white flex items-center">
                                    <i class="fas fa-ban mr-3 text-red-400"></i>
                                    Prohibited Activities
                                </h3>
                                <ul class="space-y-3 text-gray-300">
                                    <li class="flex items-start">
                                        <i class="fas fa-times-circle text-red-400 mt-1 mr-3"></i>
                                        <span>No downloading or redistribution of content</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-times-circle text-red-400 mt-1 mr-3"></i>
                                        <span>No reverse engineering or hacking</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-times-circle text-red-400 mt-1 mr-3"></i>
                                        <span>No commercial use of personal accounts</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-times-circle text-red-400 mt-1 mr-3"></i>
                                        <span>No circumventing restrictions</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-times-circle text-red-400 mt-1 mr-3"></i>
                                        <span>No automated access or scraping</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <!-- Content & Copyright -->
                            <div class="term-card bg-amber-900/10 border border-amber-500/30 rounded-lg p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                                <h3 class="text-xl font-bold mb-4 text-white flex items-center">
                                    <i class="fas fa-gavel mr-3 text-amber-400"></i>
                                    Content & Copyright
                                </h3>
                                <ul class="space-y-3 text-gray-300">
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Content licensed for streaming only</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Respect intellectual property rights</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Availability may vary by region</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>We may remove content anytime</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Report copyright violations</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Privacy & Data Protection -->
                            <div class="term-card bg-purple-900/10 border border-purple-500/30 rounded-lg p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                                <h3 class="text-xl font-bold mb-4 text-white flex items-center">
                                    <i class="fas fa-shield-alt mr-3 text-purple-400"></i>
                                    Privacy & Data Protection
                                </h3>
                                <ul class="space-y-3 text-gray-300">
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Data use outlined in Privacy Policy</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Viewing data improves recommendations</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Industry-standard security measures</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>Data deletion available on request</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-400 mt-1 mr-3"></i>
                                        <span>GDPR and privacy law compliant</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Service Availability -->
                            <div class="term-card bg-gray-800 border border-gray-700 rounded-lg p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                                <h3 class="text-xl font-bold mb-4 text-white flex items-center">
                                    <i class="fas fa-exclamation-triangle mr-3 text-yellow-400"></i>
                                    Service Availability
                                </h3>
                                <ul class="space-y-3 text-gray-300">
                                    <li class="flex items-start">
                                        <i class="fas fa-info-circle text-blue-400 mt-1 mr-3"></i>
                                        <span>Service may vary due to maintenance</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-info-circle text-blue-400 mt-1 mr-3"></i>
                                        <span>Features may be modified or discontinued</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-info-circle text-blue-400 mt-1 mr-3"></i>
                                        <span>Technical issues may affect streaming</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-info-circle text-blue-400 mt-1 mr-3"></i>
                                        <span>Notice provided for significant changes</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-info-circle text-blue-400 mt-1 mr-3"></i>
                                        <span>No guarantee of uninterrupted service</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Footer of Terms Card -->
                        <div class="mt-12 pt-8 border-t border-gray-700">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <h4 class="text-white mb-4 text-lg font-semibold">Contact Information</h4>
                                    <div class="space-y-3">
                                        <p class="text-gray-400 flex items-start">
                                            <i class="fas fa-envelope mt-1 mr-3 text-indigo-400"></i>
                                            <span>legal@hkflix.com</span>
                                        </p>
                                        <p class="text-gray-400 flex items-start">
                                            <i class="fas fa-phone mt-1 mr-3 text-indigo-400"></i>
                                            <span>+1 (555) 123-4567</span>
                                        </p>
                                        <p class="text-gray-400 flex items-start">
                                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-indigo-400"></i>
                                            <span>123 Broadway Street, NY 10001</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="md:text-right">
                                    <h4 class="text-white mb-4 text-lg font-semibold">Last Updated</h4>
                                    <p class="text-gray-400 mb-3">
                                        <span class="font-bold text-white">December 15, 2024</span>
                                    </p>
                                    <p class="text-gray-400 text-sm">
                                        We may update these terms from time to time. Continued use constitutes acceptance.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Explanation Section -->
    <section class="py-16 bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">Watch Our Privacy Policy Explained</h2>
                <p class="text-gray-400">A quick video overview of how we protect your data</p>
            </div>
            <div class="max-w-3xl mx-auto">
                <div class="aspect-w-16 aspect-h-9 rounded-xl overflow-hidden shadow-2xl">
                    <video controls class="w-full" poster="{{ asset('images/video-poster.jpg') }}">
                        <source src="{{ asset('video/privacy.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16 bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-6">Questions About Our Terms?</h2>
                <p class="text-gray-400 mb-8">Our legal team is here to help with any questions or concerns</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('contact') }}" class="inline-flex items-center bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-6 py-3 rounded-full font-medium transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <i class="fas fa-envelope mr-2"></i> Contact Legal Team
                    </a>
                    <a href="" class="inline-flex items-center border border-gray-500 hover:bg-gray-700 text-white px-6 py-3 rounded-full font-medium transition-all duration-300 hover:-translate-y-1">
                        <i class="fas fa-question-circle mr-2"></i> View FAQ
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile menu toggle
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const navbarMenu = document.getElementById('navbar-menu');
            
            if (mobileMenuButton && navbarMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    navbarMenu.classList.toggle('hidden');
                });
            }
            
            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('nav');
                if (navbar) {
                    if (window.scrollY > 50) {
                        navbar.classList.add('shadow-lg', 'py-3');
                        navbar.classList.remove('py-4');
                    } else {
                        navbar.classList.remove('shadow-lg', 'py-3');
                        navbar.classList.add('py-4');
                    }
                }
            });
            
            // Add animation to term cards when they come into view
            const termCards = document.querySelectorAll('.term-card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    }
                });
            }, { threshold: 0.1 });
            
            termCards.forEach(card => {
                observer.observe(card);
            });
            
            // Add click effect to term cards
            termCards.forEach(card => {
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                });
            });
        });
    </script>
@endsection