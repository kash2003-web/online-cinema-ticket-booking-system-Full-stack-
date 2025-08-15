@extends('user.component.layout')

@section('content')
    <!-- Hero Section -->
    <section class="relative h-[60vh] overflow-hidden">

        <!-- Video Background -->
       <video autoplay muted loop playsinline class="w-full h-full object-cover opacity -z-10">
          <source src="{{ asset('videos/book-bg.mp4') }}" type="video/mp4">
        </video>
       
        
        <!-- Dark overlay -->
        <div class="absolute inset-0 bg-black/50 -z-10"></div>
        
        <!-- Content -->
        <div class="container mx-auto h-full flex items-center px-4 relative z-10">
            <div class="text-center w-full">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
                    Book Your Movie Tickets
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 mb-8">
                    Choose your favorite movie and enjoy the experience
                </p>
            </div>
        </div>
    </section>

    <!-- Booking Steps -->
    <div class="booking-container bg-gray-900 py-12" id="booking">
        <div class="container mx-auto px-4">
            <!-- Steps Indicator -->
            <div class="flex justify-center mb-12">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="step flex flex-col items-center mx-4 mb-4 md:mb-0" data-step="1">
                        <div class="w-12 h-12 rounded-full bg-red-600 flex items-center justify-center text-white font-bold mb-2">1</div>
                        <span class="text-white font-medium">Select Movie</span>
                    </div>
                    <div class="hidden md:block w-16 h-1 bg-gray-600 mx-2"></div>
                    <div class="step flex flex-col items-center mx-4 mb-4 md:mb-0" data-step="2">
                        <div class="w-12 h-12 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 font-bold mb-2">2</div>
                        <span class="text-gray-400">Choose Showtime</span>
                    </div>
                    <div class="hidden md:block w-16 h-1 bg-gray-600 mx-2"></div>
                    <div class="step flex flex-col items-center mx-4 mb-4 md:mb-0" data-step="3">
                        <div class="w-12 h-12 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 font-bold mb-2">3</div>
                        <span class="text-gray-400">Select Seats</span>
                    </div>
                    <div class="hidden md:block w-16 h-1 bg-gray-600 mx-2"></div>
                    <div class="step flex flex-col items-center mx-4" data-step="4">
                        <div class="w-12 h-12 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 font-bold mb-2">4</div>
                        <span class="text-gray-400">Payment</span>
                    </div>
                </div>
            </div>

            <!-- Step 1: Movie Selection -->
            <div id="step1" class="step-content active">
                <h2 class="text-3xl text-center text-white mb-8">Now Showing</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($movies as $movie)
                    <div class="movie-card bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700 transition-all duration-300 hover:shadow-red-500/20" data-movie-id="{{ $movie->id }}">
                        <img src="{{ asset('storage/' . $movie->poster_url) }}" alt="{{ $movie->title }}" class="w-full h-80 object-cover">
                        <div class="p-4">
                            <h3 class="text-xl font-bold text-white mb-2">{{ $movie->title }}</h3>
                            <div class="flex justify-between text-sm text-gray-400 mb-3">
                                <span>{{ $movie->title }} ({{ $movie->duration_minutes }} mins)</span>
                                <span>{{ $movie->genre }}</span>
                            </div>
                            <p class="text-gray-300 text-sm mb-4">{{ Str::limit($movie->description, 100) }}</p>
                            <button class="select-movie w-full py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-300">
                                Select Movie
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Step 2: Showtime Selection -->
            <div id="step2" class="step-content hidden">
                <div class="max-w-3xl mx-auto bg-gray-800 rounded-lg p-6 border border-gray-700">
                    <div class="flex items-center mb-6">
                        <button id="backToMovies" class="mr-4 text-gray-400 hover:text-white">
                            <i class="fas fa-arrow-left text-xl"></i>
                        </button>
                        <h2 class="text-2xl font-bold text-white">Select Showtime</h2>
                    </div>
                    
                    <div class="flex items-center mb-8">
                        <img id="selectedMoviePoster" src="" class="w-24 h-32 object-cover rounded-md mr-4">
                        <div>
                            <h3 id="selectedMovieTitle" class="text-xl font-bold text-white"></h3>
                            <p id="selectedMovieInfo" class="text-gray-400"></p>
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-semibold text-white mb-4">Available Showtimes</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
                        @foreach($showtimes as $showtime)
                        <button class="showtime-btn py-2 px-3 bg-gray-700 text-gray-300 rounded-md hover:bg-red-600 hover:text-white transition duration-300" 
                                data-showtime-id="{{ $showtime->id }}"
                                data-time="{{ $showtime->start_time }}"
                                data-hall="{{ $showtime->hall->name }}"
                                data-available-seats="{{ $showtime->available_seats }}">
                            {{ \Carbon\Carbon::parse($showtime->start_time)->format('g:i A') }}
                            <div class="text-xs mt-1">{{ $showtime->hall->name }}</div>
                        </button>
                        @endforeach
                    </div>
                    
                    <button id="proceedToSeats" class="w-full py-3 bg-red-600 text-white rounded-md text-lg font-medium hover:bg-red-700 transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Next: Select Seats <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </div>

            <!-- Step 3: Seat Selection -->
            <div id="step3" class="step-content hidden">
                <div class="max-w-4xl mx-auto bg-gray-800 rounded-lg p-6 border border-gray-700">
                    <div class="flex items-center mb-6">
                        <button id="backToShowtimes" class="mr-4 text-gray-400 hover:text-white">
                            <i class="fas fa-arrow-left text-xl"></i>
                        </button>
                        <h2 class="text-2xl font-bold text-white">Select Your Seats</h2>
                    </div>
                    
                    <div class="flex flex-col md:flex-row gap-8">
                        <div class="md:w-2/3">
                            <!-- Seat Selection by Count -->
                            <div class="bg-gray-900 p-4 rounded-lg mb-6">
                                <h3 class="text-lg font-semibold text-white mb-4">Quick Selection</h3>
                                    <!-- In the Step 3: Seat Selection section -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-gray-400 text-sm mb-2">Standard Seats (Rs.200)</label>
                                            <input type="number" min="0" max="10" value="0" class="standard-seats w-full bg-gray-800 border border-gray-700 rounded-md px-3 py-2 text-white">
                                        </div>
                                        <div>
                                            <label class="block text-gray-400 text-sm mb-2">VIP Seats (Rs.350)</label>
                                            <input type="number" min="0" max="10" value="0" class="vip-seats w-full bg-gray-800 border border-gray-700 rounded-md px-3 py-2 text-white">
                                        </div>
                                    </div>
                                <!-- In the Step 3 summary section -->
                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-400">Standard Seats (x<span id="standardCount">0</span>):</span>
                                    <span class="text-white">Rs.<span id="standardTotal">0</span></span>
                                </div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-400">VIP Seats (x<span id="vipCount">0</span>):</span>
                                    <span class="text-white">Rs.<span id="vipTotal">0</span></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="md:w-1/3">
                            <div class="bg-gray-900 p-4 rounded-lg sticky top-4">
                                <h3 class="text-lg font-semibold text-white mb-4">Booking Summary</h3>
                                
                                <div class="space-y-3 mb-4">
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Movie:</span>
                                        <span class="text-white" id="summaryMovie"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Showtime:</span>
                                        <span class="text-white" id="summaryShowtime"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Hall:</span>
                                        <span class="text-white" id="summaryHall"></span>
                                    </div>
                                </div>
                                
                                <div class="border-t border-gray-700 pt-3 mb-3">
                                    <div class="flex justify-between mb-2">
                                        <span class="text-gray-400">Standard Seats (x<span id="standardCount">0</span>):</span>
                                        <span class="text-white">Rs.<span id="standardTotal">0</span></span>
                                    </div>
                                    <div class="flex justify-between mb-2">
                                        <span class="text-gray-400">VIP Seats (x<span id="vipCount">0</span>):</span>
                                        <span class="text-white">Rs.<span id="vipTotal">0</span></span>
                                    </div>
                                </div>
                                
                                <div class="border-t border-gray-700 pt-3 mb-4">
                                    <div class="flex justify-between font-medium">
                                        <span class="text-gray-300">Total:</span>
                                        <span class="text-white">Rs.<span id="summaryTotal">0</span></span>
                                    </div>
                                </div>
                                
                                <button id="proceedToPayment" class="w-full py-3 bg-red-600 text-white rounded-md text-lg font-medium hover:bg-red-700 transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                    Proceed to Payment <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 4: Payment -->
            <div id="step4" class="step-content hidden">
                <div class="max-w-3xl mx-auto bg-gray-800 rounded-lg p-6 border border-gray-700">
                    <div class="flex items-center mb-6">
                        <button id="backToSeats" class="mr-4 text-gray-400 hover:text-white">
                            <i class="fas fa-arrow-left text-xl"></i>
                        </button>
                        <h2 class="text-2xl font-bold text-white">Payment Details</h2>
                    </div>
                    
                    <div class="flex flex-col md:flex-row gap-8">
                        <div class="md:w-2/3">
                            <div class="bg-gray-900 p-4 rounded-lg mb-6">
                                <h3 class="text-lg font-semibold text-white mb-4">Enter Payment Information</h3>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-2">Card Number</label>
                                        <input type="text" placeholder="1234 5678 9012 3456" class="w-full bg-gray-800 border border-gray-700 rounded-md px-3 py-2 text-white" id="cardNumber">
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-gray-400 text-sm mb-2">Expiry Date</label>
                                            <input type="text" placeholder="MM/YY" class="w-full bg-gray-800 border border-gray-700 rounded-md px-3 py-2 text-white" id="expiryDate">
                                        </div>
                                        <div>
                                            <label class="block text-gray-400 text-sm mb-2">CVV</label>
                                            <input type="text" placeholder="123" class="w-full bg-gray-800 border border-gray-700 rounded-md px-3 py-2 text-white" id="cvv">
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-2">Name on Card</label>
                                        <input type="text" placeholder="John Doe" class="w-full bg-gray-800 border border-gray-700 rounded-md px-3 py-2 text-white" id="cardName">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gray-900 p-4 rounded-lg">
                                <h3 class="text-lg font-semibold text-white mb-4">Order Summary</h3>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Movie:</span>
                                        <span class="text-white" id="paymentMovie"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Showtime:</span>
                                        <span class="text-white" id="paymentShowtime"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Standard Seats:</span>
                                        <span class="text-white" id="paymentStandardSeats">0</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">VIP Seats:</span>
                                        <span class="text-white" id="paymentVipSeats">0</span>
                                    </div>
                                    <div class="border-t border-gray-700 pt-3 mt-3">
                                        <div class="flex justify-between font-medium">
                                            <span class="text-gray-300">Total Amount:</span>
                                            <span class="text-white">Rs.<span id="paymentTotal">0</span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="md:w-1/3">
                            <div class="bg-gray-900 p-4 rounded-lg sticky top-4">
                                <h3 class="text-lg font-semibold text-white mb-4">Payment Security</h3>
                                <div class="flex items-center mb-4">
                                    <i class="fas fa-lock text-green-500 text-2xl mr-3"></i>
                                    <span class="text-gray-300 text-sm">Your payment is securely processed</span>
                                </div>
                                <div class="flex flex-wrap gap-2 mb-6">
                                    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/apple/apple-original.svg" class="h-8" alt="Apple Pay">
                                    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/google/google-original.svg" class="h-8" alt="Google Pay">
                                </div>
                                
                                <button id="confirmPayment" class="w-full py-3 bg-red-600 text-white rounded-md text-lg font-medium hover:bg-red-700 transition duration-300">
                                    Pay Rs.<span id="confirmPaymentAmount">0</span>
                                </button>
                                
                                <p class="text-xs text-gray-500 mt-3">
                                    By completing your purchase, you agree to our Terms of Service and Privacy Policy.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 z-50 hidden w-full h-full overflow-auto bg-black/80">
        <div class="relative max-w-md mx-auto my-8 bg-gray-800 text-gray-300 rounded-lg shadow-xl border border-gray-700 p-8 text-center">
            <i class="fas fa-check-circle text-green-500 text-6xl mb-4"></i>
            <h2 class="text-2xl font-bold text-white mb-4">Booking Confirmed!</h2>
            <p class="mb-4">
                Your tickets for <span class="font-semibold text-white" id="confirmMovie"></span> at 
                <span class="font-semibold text-white" id="confirmTime"></span> have been booked successfully.
            </p>
            <p class="mb-6">
                Booking Reference: <strong class="text-white" id="bookingRef"></strong>
            </p>
            <div class="flex justify-center gap-4">
                <a href="#" id="downloadTicket" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                    <i class="fas fa-download mr-2"></i>Download Ticket
                </a>
                <button id="closeModal" class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-300">
                    Done
                </button>
            </div>
        </div>
    </div>

    <!-- Thank You Modal -->
    <div id="thankYouModal" class="fixed inset-0 z-50 hidden w-full h-full overflow-auto bg-black/80">
        <div class="relative max-w-md mx-auto my-8 bg-gray-800 text-gray-300 rounded-lg shadow-xl border border-gray-700 p-8 text-center">
            <i class="fas fa-heart text-red-500 text-6xl mb-4"></i>
            <h2 class="text-2xl font-bold text-white mb-4">Thank You!</h2>
            <p class="mb-6">
                Your ticket has been downloaded. We hope you enjoy the movie!
            </p>
            <button id="closeThankYouModal" class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-300">
                Close
            </button>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const step1 = document.getElementById('step1');
            const step2 = document.getElementById('step2');
            const step3 = document.getElementById('step3');
            const step4 = document.getElementById('step4');
            const backToMovies = document.getElementById('backToMovies');
            const backToShowtimes = document.getElementById('backToShowtimes');
            const backToSeats = document.getElementById('backToSeats');
            const proceedToSeats = document.getElementById('proceedToSeats');
            const proceedToPayment = document.getElementById('proceedToPayment');
            const confirmPayment = document.getElementById('confirmPayment');
            const closeModal = document.getElementById('closeModal');
            const closeThankYouModal = document.getElementById('closeThankYouModal');
            const downloadTicket = document.getElementById('downloadTicket');
            const successModal = document.getElementById('successModal');
            const thankYouModal = document.getElementById('thankYouModal');
            const standardSeatsInput = document.querySelector('.standard-seats');
            const vipSeatsInput = document.querySelector('.vip-seats');
            
            // State variables
            let selectedMovie = null;
            let selectedShowtime = null;
            let bookingReference = '';
            let standardSeatsCount = 0;
            let vipSeatsCount = 0;
            let totalAmount = 0;
            
            // Event Listeners
            document.querySelectorAll('.select-movie').forEach(button => {
                button.addEventListener('click', function() {
                    const movieCard = this.closest('.movie-card');
                    selectedMovie = {
                        id: movieCard.dataset.movieId,
                        title: movieCard.querySelector('h3').textContent,
                        poster: movieCard.querySelector('img').src,
                        duration: movieCard.querySelectorAll('span')[0].textContent,
                        genre: movieCard.querySelectorAll('span')[1].textContent
                    };
                    
                    // Update step 2 UI
                    document.getElementById('selectedMoviePoster').src = selectedMovie.poster;
                    document.getElementById('selectedMovieTitle').textContent = selectedMovie.title;
                    document.getElementById('selectedMovieInfo').textContent = `${selectedMovie.duration} • ${selectedMovie.genre}`;
                    
                    // Update steps
                    updateSteps(2);
                });
            });
            
            backToMovies.addEventListener('click', function() {
                selectedMovie = null;
                updateSteps(1);
            });
            
            document.querySelectorAll('.showtime-btn').forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    document.querySelectorAll('.showtime-btn').forEach(btn => {
                        btn.classList.remove('bg-red-600', 'text-white');
                        btn.classList.add('bg-gray-700', 'text-gray-300');
                    });
                    
                    // Add active class to clicked button
                    this.classList.remove('bg-gray-700', 'text-gray-300');
                    this.classList.add('bg-red-600', 'text-white');
                    
                    selectedShowtime = {
                        id: this.dataset.showtimeId,
                        time: this.dataset.time,
                        hall: this.dataset.hall,
                        availableSeats: parseInt(this.dataset.availableSeats)
                    };
                    
                    proceedToSeats.disabled = false;
                });
            });
            
            proceedToSeats.addEventListener('click', function() {
                if (selectedMovie && selectedShowtime) {
                    // Update summary
                    document.getElementById('summaryMovie').textContent = selectedMovie.title;
                    document.getElementById('summaryShowtime').textContent = selectedShowtime.time;
                    document.getElementById('summaryHall').textContent = selectedShowtime.hall;
                    
                    // Update payment section
                    document.getElementById('paymentMovie').textContent = selectedMovie.title;
                    document.getElementById('paymentShowtime').textContent = selectedShowtime.time;
                    
                    updateSteps(3);
                }
            });
            
            backToShowtimes.addEventListener('click', function() {
                updateSteps(2);
            });
            
            // Seat count input changes
            standardSeatsInput.addEventListener('change', function() {
                const value = parseInt(this.value);
                const maxStandard = selectedShowtime.availableSeats - vipSeatsCount;
                
                if (isNaN(value)) {
                    this.value = 0;
                } else if (value < 0) {
                    this.value = 0;
                } else if (value > 10) {
                    this.value = 10;
                } else if (value > maxStandard) {
                    this.value = maxStandard;
                    alert(`Only ${selectedShowtime.availableSeats} seats available for this showtime.`);
                }
                
                updateSeatCounts();
            });
            
            vipSeatsInput.addEventListener('change', function() {
                const value = parseInt(this.value);
                const maxVip = selectedShowtime.availableSeats - standardSeatsCount;
                
                if (isNaN(value)) {
                    this.value = 0;
                } else if (value < 0) {
                    this.value = 0;
                } else if (value > 10) {
                    this.value = 10;
                } else if (value > maxVip) {
                    this.value = maxVip;
                    alert(`Only ${selectedShowtime.availableSeats} seats available for this showtime.`);
                }
                
                updateSeatCounts();
            });
            
            // Input changes for seat counts
            standardSeatsInput.addEventListener('input', function() {
                updateSeatCounts();
            });
            
            vipSeatsInput.addEventListener('input', function() {
                updateSeatCounts();
            });
            
            proceedToPayment.addEventListener('click', function() {
                if (standardSeatsCount > 0 || vipSeatsCount > 0) {
                    // Update payment summary
                    document.getElementById('paymentStandardSeats').textContent = standardSeatsCount;
                    document.getElementById('paymentVipSeats').textContent = vipSeatsCount;
                    document.getElementById('paymentTotal').textContent = totalAmount;
                    document.getElementById('confirmPaymentAmount').textContent = totalAmount;
                    
                    updateSteps(4);
                }
            });
            
            backToSeats.addEventListener('click', function() {
                updateSteps(3);
            });
            
confirmPayment.addEventListener('click', async function() {
    // Validate payment form
    const cardNumber = document.getElementById('cardNumber').value;
    const expiryDate = document.getElementById('expiryDate').value;
    const cvv = document.getElementById('cvv').value;
    const cardName = document.getElementById('cardName').value;
    
    if (!cardNumber || !expiryDate || !cvv || !cardName) {
        alert('Please fill in all payment details');
        return;
    }

    // Disable button to prevent multiple clicks
    this.disabled = true;
    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';

    try {
        // Send booking data to server
        const response = await fetch('{{ route("booking.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                showtime_id: selectedShowtime.id,
                standard_seats: standardSeatsCount,
                vip_seats: vipSeatsCount,
                total_amount: totalAmount  // Send the calculated total amount
            })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Booking failed');
        }

        if (data.status === 'error') {
            throw new Error(data.message);
        }

        // Update confirmation modal with real booking data
        bookingReference = data.booking.reference;
        document.getElementById('confirmMovie').textContent = data.booking.movie;
        document.getElementById('confirmTime').textContent = new Date(data.booking.showtime).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        document.getElementById('bookingRef').textContent = data.booking.reference;

        // Update ticket download with actual seat counts
        document.querySelector('#downloadTicket').dataset.standardSeats = data.booking.standard_seats;
        document.querySelector('#downloadTicket').dataset.vipSeats = data.booking.vip_seats;
        document.querySelector('#downloadTicket').dataset.totalAmount = data.booking.total_amount;

        // Show success modal
        successModal.classList.remove('hidden');
    } catch (error) {
        alert(error.message);
        this.disabled = false;
        this.innerHTML = 'Pay Rs.<span id="confirmPaymentAmount">' + totalAmount + '</span>';
    }
});
            
            // Update download ticket handler to use actual data
downloadTicket.addEventListener('click', async function(e) {
    e.preventDefault();
    
    const bookingData = {
        reference: bookingReference,
        movie: selectedMovie.title,
        showtime: selectedShowtime.time,
        hall: selectedShowtime.hall,
        standard_seats: this.dataset.standardSeats || 0,
        vip_seats: this.dataset.vipSeats || 0,
        total_amount: this.dataset.totalAmount || 0
    };

    try {
        // Show loading state
        this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Generating PDF...';
        
        // Call backend to generate PDF
        const response = await fetch('/generate-ticket', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(bookingData)
        });

        if (!response.ok) {
            throw new Error('Failed to generate PDF');
        }

        // Get the PDF blob
        const blob = await response.blob();
        const url = URL.createObjectURL(blob);
        
        // Create download link
        const a = document.createElement('a');
        a.href = url;
        a.download = `ticket-${bookingReference}.pdf`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        
        // Hide success modal and show thank you modal
        successModal.classList.add('hidden');
        thankYouModal.classList.remove('hidden');
        
    } catch (error) {
        alert(error.message);
    } finally {
        this.innerHTML = '<i class="fas fa-download mr-2"></i>Download Ticket';
    }
});
            
            closeModal.addEventListener('click', function() {
                successModal.classList.add('hidden');
                resetBooking();
            });
            
            closeThankYouModal.addEventListener('click', function() {
                thankYouModal.classList.add('hidden');
                resetBooking();
            });
            
            // Helper Functions
            function updateSteps(step) {
                // Hide all steps
                document.querySelectorAll('.step-content').forEach(el => {
                    el.classList.add('hidden');
                });
                
                // Show current step
                document.getElementById(`step${step}`).classList.remove('hidden');
                
                // Update step indicators
                document.querySelectorAll('.step').forEach(el => {
                    const stepNumber = parseInt(el.dataset.step);
                    const circle = el.querySelector('div');
                    const text = el.querySelector('span');
                    
                    if (stepNumber === step) {
                        circle.classList.remove('bg-gray-700', 'text-gray-400');
                        circle.classList.add('bg-red-600', 'text-white');
                        text.classList.remove('text-gray-400');
                        text.classList.add('text-white', 'font-medium');
                    } else if (stepNumber < step) {
                        circle.classList.remove('bg-gray-700', 'text-gray-400');
                        circle.classList.add('bg-green-500', 'text-white');
                        text.classList.remove('text-gray-400');
                        text.classList.add('text-green-500', 'font-medium');
                    } else {
                        circle.classList.remove('bg-red-600', 'bg-green-500', 'text-white');
                        circle.classList.add('bg-gray-700', 'text-gray-400');
                        text.classList.remove('text-white', 'text-green-500', 'font-medium');
                        text.classList.add('text-gray-400');
                    }
                });
            }
            
function updateSeatCounts() {
    standardSeatsCount = parseInt(standardSeatsInput.value) || 0;
    vipSeatsCount = parseInt(vipSeatsInput.value) || 0;
    
    // Prices should match what's in your controller
    const standardPrice = 200;
    const vipPrice = 350;
    
    const standardTotal = standardSeatsCount * standardPrice;
    const vipTotal = vipSeatsCount * vipPrice;
    totalAmount = standardTotal + vipTotal;
    
    // Update all displays of the total amount
    document.getElementById('standardCount').textContent = standardSeatsCount;
    document.getElementById('vipCount').textContent = vipSeatsCount;
    document.getElementById('standardTotal').textContent = standardTotal;
    document.getElementById('vipTotal').textContent = vipTotal;
    document.getElementById('summaryTotal').textContent = totalAmount;
    document.getElementById('paymentTotal').textContent = totalAmount;
    document.getElementById('confirmPaymentAmount').textContent = totalAmount;
    
    // Enable/disable proceed button
    proceedToPayment.disabled = (standardSeatsCount + vipSeatsCount) === 0;
}
            
            function generateBookingReference() {
                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                let result = '';
                
                for (let i = 0; i < 8; i++) {
                    result += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                
                return result;
            }
            
            function resetBooking() {
                // Reset state
                selectedMovie = null;
                selectedShowtime = null;
                bookingReference = '';
                standardSeatsCount = 0;
                vipSeatsCount = 0;
                totalAmount = 0;
                
                // Reset UI
                updateSteps(1);
                document.querySelectorAll('.showtime-btn').forEach(btn => {
                    btn.classList.remove('bg-red-600', 'text-white');
                    btn.classList.add('bg-gray-700', 'text-gray-300');
                });
                proceedToSeats.disabled = true;
                
                // Reset inputs
                standardSeatsInput.value = '0';
                vipSeatsInput.value = '0';
                
                // Reset summary
                document.getElementById('standardCount').textContent = '0';
                document.getElementById('vipCount').textContent = '0';
                document.getElementById('standardTotal').textContent = '0';
                document.getElementById('vipTotal').textContent = '0';
                document.getElementById('summaryTotal').textContent = '0';
                proceedToPayment.disabled = true;
                
                // Reset payment form
                document.getElementById('cardNumber').value = '';
                document.getElementById('expiryDate').value = '';
                document.getElementById('cvv').value = '';
                document.getElementById('cardName').value = '';
            }
        });
    </script>
@endsection