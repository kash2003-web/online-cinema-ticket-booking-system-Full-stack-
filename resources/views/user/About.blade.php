@extends('user.component.layout')

@section('content')

    <!-- Hero Section -->
  <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-16">
    <!-- Background image with overlay -->
    <div class="absolute inset-0 z-0">
        <!-- Background image -->
        <img src="{{ asset('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') }}" 
             alt="HKFlix Cinema" 
             class="w-full h-full object-cover">
        
        <!-- Dark overlay for better text contrast -->
        <div class="absolute inset-0 bg-black/60"></div>
        
        <!-- Floating elements (keep your existing ones) -->
        <div class="absolute inset-0 overflow-hidden opacity-20">
            <div class="absolute top-1/4 left-1/4 w-32 h-32 rounded-full bg-red-600 blur-3xl opacity-30 animate-float"></div>
            <div class="absolute bottom-1/3 right-1/4 w-40 h-40 rounded-full bg-red-900 blur-3xl opacity-20 animate-float" style="animation-delay: 1s;"></div>
            <div class="absolute top-2/3 right-1/3 w-24 h-24 rounded-full bg-gray-600 blur-3xl opacity-20 animate-float" style="animation-delay: 2s;"></div>
        </div>
    </div>
    
    <!-- Hero content (keep your existing content) -->
    <div class="relative z-10 text-center px-4 max-w-4xl">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 animate__animated animate__fadeInDown">
            About <span class="gradient-text">HKFlix</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-gray-300 animate__animated animate__fadeInUp animate__delay-1s">
            Your Ultimate Destination for Premium Entertainment
        </p>
        <div class="inline-flex items-center bg-gray-800/50 backdrop-blur-sm px-6 py-3 rounded-full border border-gray-700 animate__animated animate__fadeInUp animate__delay-2s">
            <i class="fas fa-heart text-red-500 mr-2"></i>
            <span>Bringing Stories to Life Since 2020</span>
        </div>
    </div>
</section>

    <!-- Story Section -->
    <section class="py-20 bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-1/2">
                    <div class="rounded-xl overflow-hidden shadow-2xl transform transition duration-500 hover:scale-105">
                        <img src="https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                             alt="Movie Theater" 
                             class="w-full h-auto">
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <h2 class="text-3xl md:text-4xl font-bold mb-6">Our Story</h2>
                    <p class="text-gray-400 mb-6">
                        Founded in 2020, HKFlix began as a dream to revolutionize how people experience entertainment.
                        We started with a simple mission: to bring the best movies and shows directly to your screen,
                        anytime, anywhere.
                    </p>
                    <p class="text-gray-400 mb-10">
                        Today, we're proud to serve millions of movie enthusiasts worldwide, offering an extensive
                        library of content ranging from the latest blockbusters to timeless classics, indie gems to
                        exclusive originals.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gray-800/50 backdrop-blur-sm p-6 rounded-xl border-l-4 border-red-600 transition duration-300 hover:-translate-y-2 hover:shadow-lg">
                            <h3 class="text-2xl font-bold text-white mb-2 counter" data-target="10">0</h3>
                            <p class="text-gray-400">Happy Users</p>
                        </div>
                        <div class="bg-gray-800/50 backdrop-blur-sm p-6 rounded-xl border-l-4 border-red-600 transition duration-300 hover:-translate-y-2 hover:shadow-lg">
                            <h3 class="text-2xl font-bold text-white mb-2 counter" data-target="50">0</h3>
                            <p class="text-gray-400">Movies & Shows</p>
                        </div>
                        <div class="bg-gray-800/50 backdrop-blur-sm p-6 rounded-xl border-l-4 border-red-600 transition duration-300 hover:-translate-y-2 hover:shadow-lg">
                            <h3 class="text-2xl font-bold text-white mb-2 counter" data-target="190">0</h3>
                            <p class="text-gray-400">Countries</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-20 gradient-bg">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Our Mission & Values</h2>
                <p class="text-gray-300 max-w-2xl mx-auto">What drives us every day</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Mission Card 1 -->
                <div class="bg-gray-800/70 backdrop-blur-sm p-8 rounded-xl relative overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-xl">
                    <div class="absolute top-0 left-0 w-1 h-full bg-red-600"></div>
                    <div class="text-red-500 text-3xl mb-6">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Quality First</h3>
                    <p class="text-gray-400">
                        We curate only the finest content, ensuring every movie and show meets our high standards
                        for storytelling, production quality, and entertainment value.
                    </p>
                </div>
                
                <!-- Mission Card 2 -->
                <div class="bg-gray-800/70 backdrop-blur-sm p-8 rounded-xl relative overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-xl">
                    <div class="absolute top-0 left-0 w-1 h-full bg-red-600"></div>
                    <div class="text-red-500 text-3xl mb-6">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Community Focused</h3>
                    <p class="text-gray-400">
                        Our users are at the heart of everything we do. We listen to feedback, adapt to preferences,
                        and build features that enhance your viewing experience.
                    </p>
                </div>
                
                <!-- Mission Card 3 -->
                <div class="bg-gray-800/70 backdrop-blur-sm p-8 rounded-xl relative overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-xl">
                    <div class="absolute top-0 left-0 w-1 h-full bg-red-600"></div>
                    <div class="text-red-500 text-3xl mb-6">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Innovation</h3>
                    <p class="text-gray-400">
                        We constantly push boundaries with cutting-edge technology, from 4K streaming to AI-powered
                        recommendations that help you discover your next favorite film.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section class="py-20 bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Experience HKFlix</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">See what makes us different</p>
            </div>
            
            <div class="max-w-5xl mx-auto rounded-xl overflow-hidden shadow-2xl">
                <img src="https://i.pinimg.com/1200x/e3/56/64/e356644e46083e6b20e3ad1eca6190e6.jpg" 
                     alt="HKFlix Experience" 
                     class="w-full h-auto">
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Meet Our Team</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">The passionate people behind HKFlix</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Team Member 1 -->
                <div class="bg-gray-800 rounded-xl overflow-hidden transition duration-500 hover:scale-105 hover:shadow-xl">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://i.pinimg.com/736x/e6/40/f3/e640f3b70d728ba497bbe0ecb3c6f06b.jpg" alt="Sarah Johnson" class="w-full h-full object-cover">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6">
                            <h4 class="text-xl font-bold">Sarah Johnson</h4>
                            <p class="text-red-400">CEO & Founder</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-400 mb-4">
                            Visionary leader with 15+ years in entertainment industry, passionate about bringing quality content to global audiences.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="LinkedIn"><i class="fab fa-linkedin text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="Twitter"><i class="fab fa-twitter text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="Email"><i class="fas fa-envelope text-lg"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 2 -->
                <div class="bg-gray-800 rounded-xl overflow-hidden transition duration-500 hover:scale-105 hover:shadow-xl">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://i.pinimg.com/736x/c9/dc/a8/c9dca894be7a95741e9f612912d29a1e.jpg" alt="Michael Chen" class="w-full h-full object-cover">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6">
                            <h4 class="text-xl font-bold">Michael Chen</h4>
                            <p class="text-red-400">CTO</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-400 mb-4">
                            Tech innovator specializing in streaming technology and user experience, ensuring seamless viewing for millions.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="LinkedIn"><i class="fab fa-linkedin text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="GitHub"><i class="fab fa-github text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="Email"><i class="fas fa-envelope text-lg"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 3 -->
                <div class="bg-gray-800 rounded-xl overflow-hidden transition duration-500 hover:scale-105 hover:shadow-xl">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://i.pinimg.com/1200x/2c/e0/c8/2ce0c8e9423351561f91c33645141120.jpg" alt="Emma Rodriguez" class="w-full h-full object-cover">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6">
                            <h4 class="text-xl font-bold">Emma Rodriguez</h4>
                            <p class="text-red-400">Head of Content</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-400 mb-4">
                            Content curator with an eye for exceptional storytelling, responsible for our diverse and engaging movie library.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="LinkedIn"><i class="fab fa-linkedin text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="Instagram"><i class="fab fa-instagram text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="Email"><i class="fas fa-envelope text-lg"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 4 -->
                <div class="bg-gray-800 rounded-xl overflow-hidden transition duration-500 hover:scale-105 hover:shadow-xl">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://i.pinimg.com/736x/2a/c7/b8/2ac7b8dbf971b811b40769ca9f44fe5b.jpg" alt="David Kim" class="w-full h-full object-cover">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6">
                            <h4 class="text-xl font-bold">David Kim</h4>
                            <p class="text-red-400">Head of UX</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-400 mb-4">
                            UX expert dedicated to making HKFlix intuitive and enjoyable, turning every interaction into a delightful experience.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="LinkedIn"><i class="fab fa-linkedin text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="Dribbble"><i class="fab fa-dribbble text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-red-500 transition duration-300" title="Email"><i class="fas fa-envelope text-lg"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">What Our Users Say</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Hear from our satisfied customers</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-gray-700/50 backdrop-blur-sm p-8 rounded-xl border-l-4 border-red-600 transition duration-500 hover:-translate-y-2 hover:shadow-lg">
                    <div class="flex justify-center mb-6">
                        <img src="https://i.pinimg.com/736x/6a/9d/9d/6a9d9d28137be97147a827dddf3437d9.jpg" alt="Jennifer L." class="w-16 h-16 rounded-full border-2 border-red-500">
                    </div>
                    <h4 class="text-xl font-bold text-center mb-3">Jennifer L.</h4>
                    <p class="text-gray-400 mb-4 text-center">
                        "HKFlix has completely changed how I watch movies. The selection is incredible and the streaming quality is unmatched!"
                    </p>
                    <div class="flex justify-center text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="bg-gray-700/50 backdrop-blur-sm p-8 rounded-xl border-l-4 border-red-600 transition duration-500 hover:-translate-y-2 hover:shadow-lg">
                    <div class="flex justify-center mb-6">
                        <img src="https://i.pinimg.com/736x/a4/1a/97/a41a97e76816e399290c37341a0f4c58.jpg" alt="Robert T." class="w-16 h-16 rounded-full border-2 border-red-500">
                    </div>
                    <h4 class="text-xl font-bold text-center mb-3">Robert T.</h4>
                    <p class="text-gray-400 mb-4 text-center">
                        "As a film buff, I appreciate the depth of HKFlix's catalog. From indie gems to blockbusters, they have it all in stunning quality."
                    </p>
                    <div class="flex justify-center text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="bg-gray-700/50 backdrop-blur-sm p-8 rounded-xl border-l-4 border-red-600 transition duration-500 hover:-translate-y-2 hover:shadow-lg">
                    <div class="flex justify-center mb-6">
                        <img src="https://i.pinimg.com/1200x/4c/30/0f/4c300f32bc436e633d9d686dac8cc749.jpg" alt="Maria G." class="w-16 h-16 rounded-full border-2 border-red-500">
                    </div>
                    <h4 class="text-xl font-bold text-center mb-3">Maria G.</h4>
                    <p class="text-gray-400 mb-4 text-center">
                        "The family plan is perfect for us! Everyone gets their own profiles and recommendations. Best streaming service we've tried."
                    </p>
                    <div class="flex justify-center text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
@endsection