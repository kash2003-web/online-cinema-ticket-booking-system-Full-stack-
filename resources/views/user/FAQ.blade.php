@extends('user.component.layout')

@section('content')

<!-- Group Discount Banner -->
<section class="pt-24 pb-12 bg-gradient-to-br from-blue-600/20 to-gray-900/80 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80')] bg-cover bg-center opacity-20"></div>
    <div class="container mx-auto px-4 text-center py-12 relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 text-white">Group Discount</h1>
        <p class="text-lg md:text-xl mb-6 text-gray-300">Save big when you book tickets for your group!</p>
        <span class="inline-block bg-blue-600 text-white px-8 py-3 rounded-full font-bold mb-4 text-xl animate-pulse">
            15% OFF
        </span>
        <a href="#how-it-works" class="block mt-6 text-blue-400 hover:text-blue-300 transition-colors duration-300">
            <i class="fas fa-chevron-down animate-bounce"></i>
        </a>
    </div>
</section>

<!-- Group Discount Details -->
<section id="how-it-works" class="container mx-auto px-4 py-16">
    <div class="max-w-4xl mx-auto text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold mb-6 text-white relative">
            <span class="relative inline-block">
                How It Works
                <span class="absolute bottom-0 left-0 w-full h-1 bg-blue-600 rounded-full"></span>
            </span>
        </h2>
        <p class="text-xl text-gray-400">Enjoy special discounts when you book tickets for groups of 5 or more people.</p>
    </div>
    
    <div class="grid md:grid-cols-2 gap-10">
        <div class="bg-gray-800 rounded-xl p-8 border border-gray-700 transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
            <div class="text-5xl mb-8 text-blue-500 flex justify-center">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="text-2xl font-bold mb-6 text-white text-center">Group Discount Tiers</h3>
            <div class="w-full bg-gray-700 rounded-full h-3 mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-3 rounded-full" style="width: 25%"></div>
            </div>
            <ul class="space-y-4">
                <li class="flex items-start">
                    <div class="flex-shrink-0 mt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-green-500 text-white">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                    </div>
                    <span class="ml-3 text-gray-300">5-9 people: <span class="font-bold text-blue-400">15% discount</span></span>
                </li>
                <li class="flex items-start">
                    <div class="flex-shrink-0 mt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-green-500 text-white">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                    </div>
                    <span class="ml-3 text-gray-300">10-14 people: <span class="font-bold text-blue-400">20% discount</span></span>
                </li>
                <li class="flex items-start">
                    <div class="flex-shrink-0 mt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-green-500 text-white">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                    </div>
                    <span class="ml-3 text-gray-300">15+ people: <span class="font-bold text-blue-400">25% discount</span></span>
                </li>
            </ul>
        </div>
        
        <div class="bg-gray-800 rounded-xl p-8 border border-gray-700 transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
            <div class="text-5xl mb-8 text-blue-500 flex justify-center">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3 class="text-2xl font-bold mb-6 text-white text-center">Booking Requirements</h3>
            <ul class="space-y-4">
                <li class="flex items-start">
                    <div class="flex-shrink-0 mt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-green-500 text-white">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                    </div>
                    <span class="ml-3 text-gray-300">Minimum <span class="font-bold">5 tickets</span> in a single transaction</span>
                </li>
                <li class="flex items-start">
                    <div class="flex-shrink-0 mt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-green-500 text-white">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                    </div>
                    <span class="ml-3 text-gray-300">Same movie and showtime</span>
                </li>
                <li class="flex items-start">
                    <div class="flex-shrink-0 mt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-green-500 text-white">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                    </div>
                    <span class="ml-3 text-gray-300">Standard tickets only (excludes premium formats)</span>
                </li>
                <li class="flex items-start">
                    <div class="flex-shrink-0 mt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-green-500 text-white">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                    </div>
                    <span class="ml-3 text-gray-300">Advance booking recommended</span>
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- How to Book Section -->
<section class="container mx-auto px-4 py-16 bg-gray-800 rounded-xl">
    <div class="max-w-4xl mx-auto text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold mb-6 text-white relative">
            <span class="relative inline-block">
                How to Book Group Tickets
                <span class="absolute bottom-0 left-0 w-full h-1 bg-blue-600 rounded-full"></span>
            </span>
        </h2>
    </div>
    
    <div class="grid md:grid-cols-3 gap-10">
        <div class="text-center bg-gray-700/50 p-6 rounded-xl hover:bg-gray-700 transition-all duration-300">
            <div class="text-4xl mb-4 text-blue-500 font-bold">1</div>
            <h4 class="text-xl font-bold mb-3 text-white">Select Your Movie</h4>
            <p class="text-gray-400">Choose the movie and showtime for your group.</p>
        </div>
        
        <div class="text-center bg-gray-700/50 p-6 rounded-xl hover:bg-gray-700 transition-all duration-300">
            <div class="text-4xl mb-4 text-blue-500 font-bold">2</div>
            <h4 class="text-xl font-bold mb-3 text-white">Add Tickets</h4>
            <p class="text-gray-400">Select at least 5 tickets in the same transaction.</p>
        </div>
        
        <div class="text-center bg-gray-700/50 p-6 rounded-xl hover:bg-gray-700 transition-all duration-300">
            <div class="text-4xl mb-4 text-blue-500 font-bold">3</div>
            <h4 class="text-xl font-bold mb-3 text-white">Apply Discount</h4>
            <p class="text-gray-400">The discount will be automatically applied at checkout.</p>
        </div>
    </div>
    
    <div class="text-center mt-16">
        <a href="{{ route('booking') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-lg hover:from-blue-700 hover:to-purple-700 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <i class="fas fa-ticket-alt mr-3"></i> Book Group Tickets Now
        </a>
    </div>
</section>

<!-- FAQ Section -->
<section class="container mx-auto px-4 py-16">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold mb-12 text-white text-center relative">
            <span class="relative inline-block">
                Frequently Asked Questions
                <span class="absolute bottom-0 left-0 w-full h-1 bg-blue-600 rounded-full"></span>
            </span>
        </h2>
        
        <div class="space-y-4" id="faqAccordion">
            <div class="group bg-gray-800 border border-gray-700 rounded-lg overflow-hidden transition-all duration-300">
                <h3>
                    <button class="w-full px-6 py-5 text-left bg-gray-800 text-white flex justify-between items-center hover:bg-gray-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="text-lg font-medium">Can I combine group discount with other offers?</span>
                        <i class="fas fa-chevron-down transition-transform duration-300 group-[.active]:rotate-180"></i>
                    </button>
                </h3>
                <div class="px-6 pb-0 max-h-0 overflow-hidden transition-all duration-300 group-[.active]:max-h-96 group-[.active]:pb-5">
                    <p class="text-gray-400">The group discount cannot be combined with other promotional offers or discounts. It applies to standard ticket prices only.</p>
                </div>
            </div>
            
            <div class="group bg-gray-800 border border-gray-700 rounded-lg overflow-hidden transition-all duration-300">
                <h3>
                    <button class="w-full px-6 py-5 text-left bg-gray-800 text-white flex justify-between items-center hover:bg-gray-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="text-lg font-medium">Do we need to sit together as a group?</span>
                        <i class="fas fa-chevron-down transition-transform duration-300 group-[.active]:rotate-180"></i>
                    </button>
                </h3>
                <div class="px-6 pb-0 max-h-0 overflow-hidden transition-all duration-300 group-[.active]:max-h-96 group-[.active]:pb-5">
                    <p class="text-gray-400">While we recommend sitting together for the best group experience, you can choose separate seats if needed. The discount still applies as long as all tickets are purchased in the same transaction.</p>
                </div>
            </div>
            
            <div class="group bg-gray-800 border border-gray-700 rounded-lg overflow-hidden transition-all duration-300">
                <h3>
                    <button class="w-full px-6 py-5 text-left bg-gray-800 text-white flex justify-between items-center hover:bg-gray-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="text-lg font-medium">Can I get a refund for group tickets?</span>
                        <i class="fas fa-chevron-down transition-transform duration-300 group-[.active]:rotate-180"></i>
                    </button>
                </h3>
                <div class="px-6 pb-0 max-h-0 overflow-hidden transition-all duration-300 group-[.active]:max-h-96 group-[.active]:pb-5">
                    <p class="text-gray-400">Group tickets follow our standard refund policy. Refunds are available up to 24 hours before the showtime. Partial refunds for part of the group are not available.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Initialize FAQ accordion
    document.addEventListener('DOMContentLoaded', function() {
        const faqItems = document.querySelectorAll('#faqAccordion .group');
        
        faqItems.forEach(item => {
            const button = item.querySelector('button');
            
            button.addEventListener('click', () => {
                // Close other items
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
                
                // Toggle current item
                item.classList.toggle('active');
            });
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>
@endsection