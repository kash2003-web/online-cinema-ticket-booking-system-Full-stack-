@extends('user.component.layout')

@section('content')
    <!-- Hero Section -->
    <section class="relative h-screen overflow-hidden bg-dark">
      <!-- Video Background with Fallback Image -->
      <div class="absolute inset-0 z-0">
        <video autoplay muted loop playsinline class="w-full h-full object-cover opacity-70">
          <source src="{{ asset('videos/home-bg.mp4') }}" type="video/mp4">
          <!-- Fallback image if video doesn't load -->
          <img src="{{ asset('images/hero-fallback.jpg') }}" alt="Cinema experience" class="w-full h-full object-cover">
        </video>
        <!-- Gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-dark/70 to-dark/90"></div>
      </div>
        
      <!-- Hero Content -->
      <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto animate__animated animate__fadeInUp">
          <h1 class="text-4xl font-extrabold text-white sm:text-5xl md:text-6xl lg:text-7xl mb-6 leading-tight">
            Experience Cinema Like Never Before
          </h1>
          <p class="text-lg text-white/90 sm:text-xl md:text-2xl mb-8 max-w-2xl mx-auto">
            Immerse yourself in our state-of-the-art theaters with premium sound and picture quality
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <button class="inline-flex items-center justify-center px-8 py-4 bg-primary hover:bg-primary-dark text-white font-semibold rounded-full transition-all duration-300 hover:-translate-y-1 hover:shadow-xl shadow-lg shadow-primary/30 animate-pulse">
              <i class="fas fa-ticket-alt mr-3"></i>
              Book Tickets Now
            </button>
            <button class="inline-flex items-center justify-center px-8 py-4 border-2 border-white hover:border-primary text-white hover:text-primary font-semibold rounded-full transition-all duration-300 hover:-translate-y-1">
              <i class="fas fa-play-circle mr-3"></i>
              Watch Trailer
            </button>
          </div>
        </div>
        
        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
          <a href="#now-showing" class="text-white hover:text-primary transition-colors">
            <i class="fas fa-chevron-down text-2xl"></i>
          </a>
        </div>
      </div>
    </section>

    <!-- Now Showing Section -->
    <section class="container mx-auto py-12 px-4" id="now-showing">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-white relative inline-block mb-8 after:content-[''] after:absolute after:-bottom-4 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-primary">
                Now Showing
            </h2>
            <p class="text-light-gray">Book tickets for the latest blockbusters</p>
        </div>
        
        <div class="relative group">
            <div class="overflow-hidden">
                <div class="flex transition-transform duration-500 ease-in-out gap-6" id="nowShowingSlider">
                    @foreach ($movies as $movie)
                        @if($movie->status == 'now_showing')
                            <div class="w-64 flex-shrink-0">
                                <div class="h-full bg-dark-gray rounded-lg shadow-xl overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_15px_30px_rgba(229,9,20,0.3)] border border-white/5 relative group">
                                    <!-- Use actual movie image from database -->
                                    <img src="{{ asset('storage/' . $movie->poster_url) }}" alt="{{ $movie->title }}" 
                                        class="w-full h-96 object-cover transition-transform duration-500 group-hover:scale-105">

                                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-5">
                                        <h5 class="text-white font-semibold">{{ $movie->title }}</h5>

                                        <!-- Display actual genres -->
                                        <p class="text-light-gray text-sm">
                                            {{ $movie->genre }}
                                        </p>

                                        <!-- Display actual runtime and rating -->
                                        <p class="text-sm">
                                            {{ $movie->duration_minutes }} | 
                                            {{ $movie->rating }} <i class="fas fa-star text-yellow-400"></i>
                                        </p>

                                        <div class="flex justify-between items-center mt-4">
                                            <button class="border border-white text-white px-3 py-1 rounded-full hover:bg-white hover:text-dark transition-all text-sm details-btn" 
                                                    data-movie-id="{{ $movie->id }}">
                                                Details
                                            </button>
                                            <button class="bg-primary text-white px-3 py-1 rounded-full text-sm hover:bg-primary-dark transition">
                                                Book Now
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Navigation Buttons -->
            <button class="absolute top-1/2 -left-4 transform -translate-y-1/2 w-10 h-10 bg-primary/70 text-white rounded-full flex items-center justify-center hover:bg-primary/90 hover:scale-110 transition-all opacity-0 group-hover:opacity-100 z-10"
                    onclick="slideMovies('prev')">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="absolute top-1/2 -right-4 transform -translate-y-1/2 w-10 h-10 bg-primary/70 text-white rounded-full flex items-center justify-center hover:bg-primary/90 hover:scale-110 transition-all opacity-0 group-hover:opacity-100 z-10"
                    onclick="slideMovies('next')">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </section>

    <!-- Coming Soon Section -->
    <section class="container mx-auto py-12 px-4 bg-dark-gray rounded-lg" id="coming-soon">
        <div class="text-center mb-12">
            <h2 class="section-title text-3xl md:text-4xl font-bold text-white relative inline-block mb-8 animate__animated animate__fadeIn">Coming Soon</h2>
            <p class="text-light-gray">Get ready for these upcoming releases</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($movies as $movie)
                @if($movie->status == 'upcoming')
                    <div class="card movie-card h-full bg-dark-gray rounded-lg shadow-xl overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-primary/30 border border-white/5 relative">
                        <div class="coming-soon-badge absolute top-3 right-3 bg-primary text-white px-3 py-1 rounded text-sm font-bold shadow-md">Nov 15</div>
                        <video muted loop class="movie-trailer absolute top-0 left-0 w-full h-full object-cover" id="comingTrailer1">
                            <source src="https://assets.mixkit.co/videos/preview/mixkit-a-man-watching-a-movie-on-a-screen-34501-large.mp4" type="video/mp4">
                        </video>
                        <img src="{{ asset('storage/' . $movie->poster_url) }}" alt="{{ $movie->title }}" class="w-full h-96 object-cover transition-transform duration-500">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/90 to-transparent p-5 transition-all duration-300">
                            <h5 class="card-title text-white font-semibold">{{ $movie->title }}</h5>
                            <p class="card-text text-light-gray text-sm">{{ $movie->genre }} | {{ $movie->rating }} <i class="fas fa-star text-yellow-400"></i></p>
                            <div class="flex justify-between items-center mt-4">
                                <button class="btn-outline-light border border-white text-white px-3 py-1 rounded-full hover:bg-white hover:text-dark transition-all text-sm trailer-btn" data-trailer="comingTrailer1">Trailer</button>
                                <button class="btn-secondary bg-secondary text-white px-3 py-1 rounded-full text-sm notify-btn">Notify Me</button>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </section>

    <!-- Cinema Locations -->
    <section class="container mx-auto py-12 px-4" id="cinemas">
        <div class="text-center mb-12">
            <h2 class="section-title text-3xl md:text-4xl font-bold text-white relative inline-block mb-8 animate__animated animate__fadeIn">Our Cinemas</h2>
            <p class="text-white/90">Experience movies in our premium locations</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($halls as $hall)
                <div class="card h-full bg-dark-gray rounded-lg overflow-hidden border-0">
                    <img src="{{ asset('storage/' . $hall->image_path) }}" class="w-full h-48 object-cover brightness-80 transition duration-300" alt="HKFlix City Center Cinema">
                    <div class="p-5">
                        <h5 class="text-xl font-semibold text-white mb-2">{{ $hall->name }}</h5>
                        <p class="text-white mb-2"><i class="fas fa-map-marker-alt mr-2 text-primary"></i>{{ $hall->location }}</p>
                        <p class="text-white"><i class="fas fa-phone mr-2 text-success"></i>{{ $hall->contact_number }}</p>
                        {{ Str::limit($hall->description, 50) }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Special Offers Section -->
    <section class="container mx-auto py-12 px-4 bg-dark-gray rounded-lg">
        <div class="text-center mb-12">
            <h2 class="section-title text-3xl md:text-4xl font-bold text-white relative inline-block mb-8 animate__animated animate__fadeIn">Special Offers</h2>
            <p class="text-light-gray">Exclusive deals for our valued customers</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Weekday Special -->
            <div class="card h-full bg-dark rounded-lg overflow-hidden border-0 text-center p-6">
                <i class="fas fa-ticket-alt text-4xl mb-4 text-primary"></i>
                <h4 class="text-xl font-semibold text-white mb-3">Weekday Special</h4>
                <p class="text-light-gray mb-4">20% off on all weekday shows before 5 PM</p>
                <a href="#" class="inline-block border border-accent text-accent px-4 py-2 rounded-full hover:bg-accent hover:text-dark transition">Learn More</a>
            </div>

            <!-- Group Discount -->
            <div class="card h-full bg-dark rounded-lg overflow-hidden border-0 text-center p-6">
                <i class="fas fa-users text-4xl mb-4 text-success"></i>
                <h4 class="text-xl font-semibold text-white mb-3">Group Discount</h4>
                <p class="text-light-gray mb-4">Get 15% off for groups of 5 or more</p>
                <a href="#" class="inline-block border border-accent text-accent px-4 py-2 rounded-full hover:bg-accent hover:text-dark transition">Learn More</a>
            </div>

            <!-- Birthday Treat -->
            <div class="card h-full bg-dark rounded-lg overflow-hidden border-0 text-center p-6">
                <i class="fas fa-birthday-cake text-4xl mb-4 text-accent"></i>
                <h4 class="text-xl font-semibold text-white mb-3">Birthday Treat</h4>
                <p class="text-light-gray mb-4">Free popcorn & drink on your birthday</p>
                <a href="#" class="inline-block border border-accent text-accent px-4 py-2 rounded-full hover:bg-accent hover:text-dark transition">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Movie Details Modal -->
    <div class="modal fade fixed top-0 left-0 hidden w-full h-full outline-none overflow-x-hidden overflow-y-auto" id="movieDetailsModal" tabindex="-1" aria-labelledby="movieDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg relative w-auto pointer-events-none">
            <div class="modal-content border-none shadow-lg relative flex flex-col w-full pointer-events-auto bg-dark-gray text-light-gray rounded-md">
                <div class="modal-header flex items-start justify-between p-4 border-b border-medium-gray rounded-t-md">
                    <h5 class="modal-title text-xl font-semibold text-white" id="movieDetailsModalLabel">Movie Details</h5>
                    <button type="button" class="btn-close text-light-gray hover:text-white" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body p-4" id="movieDetailsContent">
                    <!-- Content will be loaded dynamically -->
                </div>
                <div class="modal-footer flex items-center justify-end p-4 border-t border-medium-gray rounded-b-md">
                    <button type="button" class="btn-secondary bg-secondary text-white px-4 py-2 rounded hover:bg-blue-700 transition" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trailer Modal -->
    <div class="modal fade fixed top-0 left-0 hidden w-full h-full outline-none overflow-x-hidden overflow-y-auto" id="trailerModal" tabindex="-1" aria-labelledby="trailerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg relative w-auto pointer-events-none">
            <div class="modal-content border-none shadow-lg relative flex flex-col w-full pointer-events-auto bg-dark-gray text-light-gray rounded-md">
                <div class="modal-header flex items-start justify-between p-4 border-b border-medium-gray rounded-t-md">
                    <h5 class="modal-title text-xl font-semibold text-white" id="trailerModalLabel">Movie Trailer</h5>
                    <button type="button" class="btn-close text-light-gray hover:text-white" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="aspect-w-16 aspect-h-9">
                        <video controls id="modalTrailerVideo" class="w-full">
                            <source src="" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
                <div class="modal-footer flex items-center justify-end p-4 border-t border-medium-gray rounded-b-md">
                    <button type="button" class="btn-secondary bg-secondary text-white px-4 py-2 rounded hover:bg-blue-700 transition" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast fixed top-5 right-5 z-50 hidden" role="alert" aria-live="assertive" aria-atomic="true" id="notificationToast">
        <div class="flex items-center bg-success text-white px-4 py-3 rounded shadow-lg">
            <div class="toast-body flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <span id="toastMessage">Notification sent successfully!</span>
            </div>
            <button type="button" class="ml-4 text-white opacity-50 hover:opacity-100 focus:outline-none" data-bs-dismiss="toast" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-xl', 'py-3');
            } else {
                navbar.classList.remove('shadow-xl', 'py-3');
            }
        });

        // Auto-play videos when card is hovered
        document.querySelectorAll('.movie-card').forEach(card => {
            const video = card.querySelector('.movie-trailer');
            
            card.addEventListener('mouseenter', () => {
                if (video) {
                    video.play().catch(e => console.log("Video play failed:", e));
                }
            });
            
            card.addEventListener('mouseleave', () => {
                if (video) {
                    video.pause();
                    video.currentTime = 0;
                }
            });
        });

        // Movie slider functionality
        function slideMovies(direction) {
            const slider = document.getElementById('nowShowingSlider');
            if (!slider) return;
            
            const currentTransform = window.getComputedStyle(slider).getPropertyValue('transform');
            const matrix = new DOMMatrix(currentTransform);
            const currentTranslateX = matrix.m41;
            
            // Calculate new translateX value
            const slideItem = document.querySelector('.movie-slider-container > div');
            if (!slideItem) return;
            
            const slideWidth = slideItem.offsetWidth + 24; // 24px for gap
            let newTranslateX = currentTranslateX - (direction * slideWidth);
            
            // Limit sliding to prevent empty space
            const maxTranslate = 0;
            const minTranslate = -(slideWidth * 3); // Adjust based on number of movies
            
            newTranslateX = Math.max(minTranslate, Math.min(maxTranslate, newTranslateX));
            
            slider.style.transform = `translateX(${newTranslateX}px)`;
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Movie details functionality
        document.querySelectorAll('.details-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const movieId = this.getAttribute('data-movie');
                showMovieDetails(movieId);
            });
        });

        function showMovieDetails(movieId) {
            // In a real application, you would fetch this data from an API
            // For this example, we'll use static data
            const movieData = {
                'avengers': {
                    title: 'Avengers: Endgame',
                    description: 'After the devastating events of Avengers: Infinity War (2018), the universe is in ruins. With the help of remaining allies, the Avengers assemble once more in order to reverse Thanos\' actions and restore balance to the universe.',
                    genre: 'Action, Adventure, Sci-Fi',
                    duration: '3h 1m',
                    rating: '4.5',
                    director: 'Anthony Russo, Joe Russo',
                    cast: 'Robert Downey Jr., Chris Evans, Mark Ruffalo',
                    releaseDate: 'April 26, 2019',
                    image: 'https://m.media-amazon.com/images/M/MV5BMTc5MDE2ODcwNV5BMl5BanBnXkFtZTgwMzI2NzQ2NzM@._V1_FMjpg_UX1000_.jpg'
                },
                'lionking': {
                    title: 'The Lion King',
                    description: 'After the murder of his father, a young lion prince flees his kingdom only to learn the true meaning of responsibility and bravery.',
                    genre: 'Animation, Adventure, Drama',
                    duration: '1h 58m',
                    rating: '4.2',
                    director: 'Jon Favreau',
                    cast: 'Donald Glover, Beyoncé, James Earl Jones',
                    releaseDate: 'July 19, 2019',
                    image: 'https://m.media-amazon.com/images/M/MV5BMjIwMjE1Nzc4NV5BMl5BanBnXkFtZTgwNDg4OTA1NzM@._V1_FMjpg_UX1000_.jpg'
                },
                'joker': {
                    title: 'Joker',
                    description: 'A mentally troubled stand-up comedian embarks on a downward spiral that leads to the creation of an iconic villain.',
                    genre: 'Crime, Drama, Thriller',
                    duration: '2h 2m',
                    rating: '4.7',
                    director: 'Todd Phillips',
                    cast: 'Joaquin Phoenix, Robert De Niro, Zazie Beetz',
                    releaseDate: 'October 4, 2019',
                    image: 'https://m.media-amazon.com/images/M/MV5BNGVjNWI4ZGUtNzE0MS00YTJmLWE0ZDctN2ZiYTk2YmI3NTYyXkEyXkFqcGdeQXVyMTkxNjUyNQ@@._V1_FMjpg_UX1000_.jpg'
                },
                'frozen': {
                    title: 'Frozen 2',
                    description: 'Anna, Elsa, Kristoff, Olaf and Sven leave Arendelle to travel to an ancient, autumn-bound forest of an enchanted land. They set out to find the origin of Elsa\'s powers in order to save their kingdom.',
                    genre: 'Animation, Adventure, Comedy',
                    duration: '1h 43m',
                    rating: '4.0',
                    director: 'Chris Buck, Jennifer Lee',
                    cast: 'Kristen Bell, Idina Menzel, Josh Gad',
                    releaseDate: 'November 22, 2019',
                    image: 'https://m.media-amazon.com/images/M/MV5BMjA0YjYyZGMtN2U0Ni00YmY4LWJkZTItYTMyMjY3NGYyMTJkXkEyXkFqcGdeQXVyNDg4NjY5OTQ@._V1_FMjpg_UX1000_.jpg'
                }
            };

            const movie = movieData[movieId];
            if (!movie) return;

            const modalContent = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="${movie.image}" class="w-full rounded-lg mb-4" alt="${movie.title}">
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-white mb-2">${movie.title}</h4>
                        <p class="text-light-gray mb-4">${movie.genre} | ${movie.duration} | ${movie.rating} <i class="fas fa-star text-yellow-400"></i></p>
                        <p class="mb-4">${movie.description}</p>
                        <hr class="border-medium-gray my-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h6 class="font-semibold text-white">Director</h6>
                                <p>${movie.director}</p>
                            </div>
                            <div>
                                <h6 class="font-semibold text-white">Cast</h6>
                                <p>${movie.cast}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h6 class="font-semibold text-white">Release Date</h6>
                            <p>${movie.releaseDate}</p>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('movieDetailsContent').innerHTML = modalContent;
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('movieDetailsModal'));
            modal.show();
        }

        // Trailer button functionality
        document.querySelectorAll('.trailer-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const trailerId = this.getAttribute('data-trailer');
                const trailerVideo = document.getElementById(trailerId);
                if (!trailerVideo) return;

                const modalVideo = document.getElementById('modalTrailerVideo');
                modalVideo.src = trailerVideo.querySelector('source').src;
                
                const modal = new bootstrap.Modal(document.getElementById('trailerModal'));
                modal.show();
                
                // Play video when modal is shown
                modal._element.addEventListener('shown.bs.modal', function() {
                    modalVideo.play();
                });
                
                // Pause video when modal is hidden
                modal._element.addEventListener('hidden.bs.modal', function() {
                    modalVideo.pause();
                    modalVideo.currentTime = 0;
                });
            });
        });

        // Notify Me button functionality
        document.querySelectorAll('.notify-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const toast = new bootstrap.Toast(document.getElementById('notificationToast'));
                document.getElementById('toastMessage').textContent = "We'll notify you when tickets are available!";
                toast.show();
            });
        });

        // Book Now button in hero section
        document.getElementById('bookNowBtn').addEventListener('click', function() {
            document.getElementById('now-showing').scrollIntoView({
                behavior: 'smooth'
            });
        });
    </script>

    <script>
    // Slider functionality
    let currentSlide = 0;
    const slider = document.getElementById('nowShowingSlider');
    const slides = document.querySelectorAll('#nowShowingSlider > div');
    const slideWidth = slides[0].offsetWidth + 24; // 24px for gap
    
    function slideMovies(direction) {
        const maxSlides = slides.length;
        const visibleSlides = Math.floor(document.querySelector('.group').offsetWidth / slideWidth);
        const maxSlide = maxSlides - visibleSlides;
        
        if (direction === 'next') {
            currentSlide = Math.min(currentSlide + 1, maxSlide);
        } else {
            currentSlide = Math.max(currentSlide - 1, 0);
        }
        
        slider.style.transform = `translateX(-${currentSlide * slideWidth}px)`;
    }
    
    // Handle window resize
    window.addEventListener('resize', () => {
        slider.style.transform = `translateX(-${currentSlide * slideWidth}px)`;
    });
</script>
@endsection