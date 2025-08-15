@extends('user.component.layout')

@section('content')

    <!-- Hero Section -->
    <section class="relative min-h-[500px] flex items-center justify-center text-center text-white bg-gradient-to-br from-blue-500 to-purple-800">
        <div class="absolute inset-0 w-full h-full opacity-20">
            <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                 alt="Cinema background" 
                 class="w-full h-full object-cover"
                 loading="lazy">
        </div>
        <div class="relative z-10 max-w-4xl px-5">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-5 animate__animated animate__fadeInDown">Contact Us</h1>
            <p class="text-xl md:text-2xl mb-6 animate__animated animate__fadeInUp animate__delay-1s">We'd love to hear from you! Get in touch with our team</p>
            <div class="bg-white text-gray-800 px-6 py-3 rounded-full inline-flex items-center animate__animated animate__fadeInUp animate__delay-1s shadow-md">
                <i class="fas fa-phone-alt mr-2 text-blue-600"></i>
                <span>24/7 Customer Support Available</span>
            </div>
        </div>
    </section>

    <!-- Contact Methods -->
    <section class="py-20 bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Get In Touch</h2>
                <p class="text-gray-400 text-lg">Choose the best way to reach us</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Phone -->
                <div class="bg-gray-800 rounded-xl p-8 transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 animate__animated animate__fadeInUp">
                    <div class="text-blue-500 text-5xl mb-6">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h4 class="text-white text-xl font-semibold mb-3">Call Us</h4>
                    <p class="text-gray-400 mb-4">Speak directly with our support team</p>
                    <h5 class="text-white text-lg font-medium mb-3">+1 (555) 123-4567</h5>
                    <p class="text-gray-500 text-sm mb-6">Available 24/7</p>
                    <a href="tel:+15551234567" 
                       class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full transition-all duration-300">
                        <i class="fas fa-phone-alt mr-2"></i>Call Now
                    </a>
                </div>
                
                <!-- Email -->
                <div class="bg-gray-800 rounded-xl p-8 transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="text-blue-500 text-5xl mb-6">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4 class="text-white text-xl font-semibold mb-3">Email Us</h4>
                    <p class="text-gray-400 mb-4">Send us a detailed message</p>
                    <h5 class="text-white text-lg font-medium mb-3">support@hkflix.com</h5>
                    <p class="text-gray-500 text-sm mb-6">Response within 2 hours</p>
                    <a href="mailto:support@hkflix.com" 
                       class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full transition-all duration-300">
                        <i class="fas fa-envelope mr-2"></i>Send Email
                    </a>
                </div>
                
                <!-- Live Chat -->
                <div class="bg-gray-800 rounded-xl p-8 transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 animate__animated animate__fadeInUp animate__delay-2s">
                    <div class="text-blue-500 text-5xl mb-6">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4 class="text-white text-xl font-semibold mb-3">Live Chat</h4>
                    <p class="text-gray-400 mb-4">Chat with us in real-time</p>
                    <h5 class="text-white text-lg font-medium mb-3">Instant Support</h5>
                    <p class="text-gray-500 text-sm mb-6">Online now</p>
                    <button class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-full transition-all duration-300" 
                            id="startChatBtn">
                        <i class="fas fa-comments mr-2"></i>Start Chat
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="py-20 bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto rounded-xl overflow-hidden shadow-2xl">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-8 px-6 text-center">
                    <h3 class="text-2xl md:text-3xl font-bold mb-2">Send Us a Message</h3>
                    <p class="text-blue-100">Fill out the form below and we'll get back to you soon</p>
                </div>
                <div class="bg-gray-900 p-8">
                    <form id="contactForm" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="firstName" class="block text-gray-300 mb-2 font-medium">First Name *</label>
                                <input type="text" id="firstName" 
                                       class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                                       required>
                            </div>
                            <div>
                                <label for="lastName" class="block text-gray-300 mb-2 font-medium">Last Name *</label>
                                <input type="text" id="lastName" 
                                       class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                                       required>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-gray-300 mb-2 font-medium">Email Address *</label>
                                <input type="email" id="email" 
                                       class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                                       required>
                            </div>
                            <div>
                                <label for="phone" class="block text-gray-300 mb-2 font-medium">Phone Number</label>
                                <input type="tel" id="phone" 
                                       class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            </div>
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-gray-300 mb-2 font-medium">Subject *</label>
                            <select id="subject" 
                                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                                    required>
                                <option value="">Select a subject</option>
                                <option value="technical">Technical Support</option>
                                <option value="billing">Billing & Payments</option>
                                <option value="content">Content Issues</option>
                                <option value="account">Account Management</option>
                                <option value="feedback">Feedback & Suggestions</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="message" class="block text-gray-300 mb-2 font-medium">Message *</label>
                            <textarea id="message" rows="5" 
                                      class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                                      required></textarea>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" id="newsletter" 
                                   class="w-5 h-5 text-blue-600 bg-gray-800 border-gray-700 rounded focus:ring-blue-500 focus:ring-2">
                            <label for="newsletter" class="ml-3 text-gray-400">
                                Subscribe to our newsletter for updates and exclusive offers
                            </label>
                        </div>
                        
                        <div class="pt-4">
                            <button type="submit" 
                                    class="w-full md:w-auto bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-8 py-4 rounded-full font-semibold uppercase tracking-wider transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1">
                                <i class="fas fa-paper-plane mr-2"></i>Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Offices Section -->
    <section class="py-20 bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Our Offices</h2>
                <p class="text-gray-400 text-lg">Visit us at one of our locations in Sri Lanka</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Colombo -->
                <div class="bg-gray-800 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 animate__animated animate__fadeInUp">
                    <div class="relative h-64 overflow-hidden">
                        <video class="w-full h-full object-cover" autoplay muted loop playsinline>
                            <source src="{{ asset('videos/colombo.mp4') }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex items-end p-6">
                            <h5 class="text-white text-xl font-semibold">Colombo Office</h5>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="space-y-3 mb-6">
                            <p class="text-gray-400 flex items-start">
                                <i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-500"></i>
                                <span>123 Galle Road, Colombo 03</span>
                            </p>
                            <p class="text-gray-400 flex items-start">
                                <i class="fas fa-phone-alt mt-1 mr-3 text-blue-500"></i>
                                <span>+94 (11) 234-5678</span>
                            </p>
                            <p class="text-gray-400 flex items-start">
                                <i class="fas fa-clock mt-1 mr-3 text-blue-500"></i>
                                <span>Mon-Fri: 9AM-5PM LKT</span>
                            </p>
                        </div>
                        <a href="https://maps.google.com?q=123+Galle+Road,+Colombo+03" 
                           target="_blank" 
                           class="inline-flex items-center border border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white px-6 py-2 rounded-full transition-all duration-300">
                            <i class="fas fa-map-marked-alt mr-2"></i>Get Directions
                        </a>
                    </div>
                </div>

                <!-- Kandy -->
                <div class="bg-gray-800 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="relative h-64 overflow-hidden">
                        <video class="w-full h-full object-cover" autoplay muted loop playsinline>
                            <source src="{{ asset('videos/kandy.mp4') }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex items-end p-6">
                            <h5 class="text-white text-xl font-semibold">Kandy Office</h5>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="space-y-3 mb-6">
                            <p class="text-gray-400 flex items-start">
                                <i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-500"></i>
                                <span>45 Peradeniya Road, Kandy 20000</span>
                            </p>
                            <p class="text-gray-400 flex items-start">
                                <i class="fas fa-phone-alt mt-1 mr-3 text-blue-500"></i>
                                <span>+94 (81) 223-4567</span>
                            </p>
                            <p class="text-gray-400 flex items-start">
                                <i class="fas fa-clock mt-1 mr-3 text-blue-500"></i>
                                <span>Mon-Fri: 9AM-5PM LKT</span>
                            </p>
                        </div>
                        <a href="https://maps.google.com?q=45+Peradeniya+Road,+Kandy+20000" 
                           target="_blank" 
                           class="inline-flex items-center border border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white px-6 py-2 rounded-full transition-all duration-300">
                            <i class="fas fa-map-marked-alt mr-2"></i>Get Directions
                        </a>
                    </div>
                </div>

                <!-- Galle -->
                <div class="bg-gray-800 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 animate__animated animate__fadeInUp animate__delay-2s">
                    <div class="relative h-64 overflow-hidden">
                        <video class="w-full h-full object-cover" autoplay muted loop playsinline>
                            <source src="{{ asset('videos/galle.mp4') }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex items-end p-6">
                            <h5 class="text-white text-xl font-semibold">Galle Office</h5>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="space-y-3 mb-6">
                            <p class="text-gray-400 flex items-start">
                                <i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-500"></i>
                                <span>78 Lighthouse Street, Galle 80000</span>
                            </p>
                            <p class="text-gray-400 flex items-start">
                                <i class="fas fa-phone-alt mt-1 mr-3 text-blue-500"></i>
                                <span>+94 (91) 224-7890</span>
                            </p>
                            <p class="text-gray-400 flex items-start">
                                <i class="fas fa-clock mt-1 mr-3 text-blue-500"></i>
                                <span>Mon-Fri: 9AM-5PM LKT</span>
                            </p>
                        </div>
                        <a href="https://maps.google.com?q=78+Lighthouse+Street,+Galle+80000" 
                           target="_blank" 
                           class="inline-flex items-center border border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white px-6 py-2 rounded-full transition-all duration-300">
                            <i class="fas fa-map-marked-alt mr-2"></i>Get Directions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Frequently Asked Questions</h2>
                <p class="text-gray-400 text-lg">Quick answers to common questions</p>
            </div>
            
            <div class="max-w-4xl mx-auto space-y-4">
                <!-- FAQ Item 1 -->
                <div class="group bg-gray-900 rounded-lg overflow-hidden transition-all duration-300">
                    <button class="w-full text-left p-6 flex justify-between items-center focus:outline-none group-hover:bg-gray-700 transition-all duration-300">
                        <h5 class="text-white text-lg font-medium">How do I reset my password?</h5>
                        <svg class="w-6 h-6 text-blue-500 transform transition-transform duration-300 group-focus:-rotate-180" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="px-6 pb-6 pt-0 max-h-0 overflow-hidden transition-all duration-300 group-focus:max-h-96 group-focus:pb-6">
                        <p class="text-gray-400">
                            You can reset your password by clicking on the "Forgot Password" link on the login page. 
                            We'll send you an email with instructions to create a new password.
                        </p>
                    </div>
                </div>
                
                <!-- FAQ Item 2 -->
                <div class="group bg-gray-900 rounded-lg overflow-hidden transition-all duration-300">
                    <button class="w-full text-left p-6 flex justify-between items-center focus:outline-none group-hover:bg-gray-700 transition-all duration-300">
                        <h5 class="text-white text-lg font-medium">What payment methods do you accept?</h5>
                        <svg class="w-6 h-6 text-blue-500 transform transition-transform duration-300 group-focus:-rotate-180" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="px-6 pb-6 pt-0 max-h-0 overflow-hidden transition-all duration-300 group-focus:max-h-96 group-focus:pb-6">
                        <p class="text-gray-400">
                            We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and in some regions, 
                            mobile payment options like Apple Pay and Google Pay.
                        </p>
                    </div>
                </div>
                
                <!-- FAQ Item 3 -->
                <div class="group bg-gray-900 rounded-lg overflow-hidden transition-all duration-300">
                    <button class="w-full text-left p-6 flex justify-between items-center focus:outline-none group-hover:bg-gray-700 transition-all duration-300">
                        <h5 class="text-white text-lg font-medium">How can I cancel my subscription?</h5>
                        <svg class="w-6 h-6 text-blue-500 transform transition-transform duration-300 group-focus:-rotate-180" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="px-6 pb-6 pt-0 max-h-0 overflow-hidden transition-all duration-300 group-focus:max-h-96 group-focus:pb-6">
                        <p class="text-gray-400">
                            You can cancel your subscription at any time by going to your Account Settings and selecting 
                            "Cancel Subscription." Your access will continue until the end of your current billing period.
                        </p>
                    </div>
                </div>
                
                <!-- FAQ Item 4 -->
                <div class="group bg-gray-900 rounded-lg overflow-hidden transition-all duration-300">
                    <button class="w-full text-left p-6 flex justify-between items-center focus:outline-none group-hover:bg-gray-700 transition-all duration-300">
                        <h5 class="text-white text-lg font-medium">Why is my video buffering?</h5>
                        <svg class="w-6 h-6 text-blue-500 transform transition-transform duration-300 group-focus:-rotate-180" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="px-6 pb-6 pt-0 max-h-0 overflow-hidden transition-all duration-300 group-focus:max-h-96 group-focus:pb-6">
                        <p class="text-gray-400">
                            Buffering can occur due to slow internet connection. Try reducing the video quality in settings, 
                            restarting your router, or connecting to a different network. If issues persist, contact our support team.
                        </p>
                    </div>
                </div>
                
                <!-- FAQ Item 5 -->
                <div class="group bg-gray-900 rounded-lg overflow-hidden transition-all duration-300">
                    <button class="w-full text-left p-6 flex justify-between items-center focus:outline-none group-hover:bg-gray-700 transition-all duration-300">
                        <h5 class="text-white text-lg font-medium">How many devices can I use with one account?</h5>
                        <svg class="w-6 h-6 text-blue-500 transform transition-transform duration-300 group-focus:-rotate-180" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="px-6 pb-6 pt-0 max-h-0 overflow-hidden transition-all duration-300 group-focus:max-h-96 group-focus:pb-6">
                        <p class="text-gray-400">
                            Our standard plan allows streaming on 2 devices simultaneously. The family plan allows up to 4 
                            simultaneous streams with individual profiles for each user.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // FAQ Accordion
            document.querySelectorAll('.group').forEach(group => {
                const button = group.querySelector('button');
                button.addEventListener('click', () => {
                    // Close other open FAQs
                    document.querySelectorAll('.group').forEach(otherGroup => {
                        if (otherGroup !== group) {
                            otherGroup.querySelector('button').classList.remove('bg-gray-700');
                            otherGroup.querySelector('div').classList.remove('max-h-96', 'pb-6');
                            otherGroup.querySelector('svg').classList.remove('-rotate-180');
                        }
                    });
                    
                    // Toggle current FAQ
                    button.classList.toggle('bg-gray-700');
                    const content = group.querySelector('div');
                    const icon = group.querySelector('svg');
                    
                    if (content.classList.contains('max-h-0')) {
                        content.classList.remove('max-h-0');
                        content.classList.add('max-h-96', 'pb-6');
                        icon.classList.add('-rotate-180');
                    } else {
                        content.classList.add('max-h-0');
                        content.classList.remove('max-h-96', 'pb-6');
                        icon.classList.remove('-rotate-180');
                    }
                });
            });
            
            // Live Chat Button
            const startChatBtn = document.getElementById('startChatBtn');
            if (startChatBtn) {
                startChatBtn.addEventListener('click', function() {
                    // In a real implementation, this would open a chat widget
                    Swal.fire({
                        title: 'Live Chat Support',
                        text: 'Our customer support representative will be with you shortly.',
                        icon: 'info',
                        confirmButtonText: 'OK',
                        background: '#1f2937',
                        color: '#fff'
                    });
                });
            }
            
            // Contact Form Submission
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Simple validation
                    const requiredFields = ['firstName', 'lastName', 'email', 'subject', 'message'];
                    let isValid = true;
                    
                    requiredFields.forEach(fieldId => {
                        const field = document.getElementById(fieldId);
                        if (!field.value.trim()) {
                            field.classList.add('border-red-500');
                            isValid = false;
                        } else {
                            field.classList.remove('border-red-500');
                        }
                    });
                    
                    if (isValid) {
                        // In a real implementation, you would submit the form via AJAX
                        Swal.fire({
                            title: 'Thank You!',
                            text: 'Your message has been sent successfully. We will get back to you within 24 hours.',
                            icon: 'success',
                            confirmButtonText: 'OK',
                            background: '#1f2937',
                            color: '#fff'
                        });
                        this.reset();
                    } else {
                        Swal.fire({
                            title: 'Oops...',
                            text: 'Please fill in all required fields.',
                            icon: 'error',
                            confirmButtonText: 'OK',
                            background: '#1f2937',
                            color: '#fff'
                        });
                    }
                });
            }
            
            // Animate elements when they come into view
            const animateElements = document.querySelectorAll('.animate__animated');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add(entry.target.dataset.animation);
                    }
                });
            }, { threshold: 0.1 });
            
            animateElements.forEach(element => {
                observer.observe(element);
            });
        });
    </script>
@endsection