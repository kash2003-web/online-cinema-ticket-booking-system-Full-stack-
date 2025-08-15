@extends('user.component.layout')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden h-[405px]">
  <!-- Video Background -->
  <video autoplay muted loop playsinline class="w-full h-full object-cover opacity -z-10">
    <source src="{{ asset('videos/movies-bg.mp4') }}" type="video/mp4">
  </video>
  
  <!-- Dark overlay for better text visibility -->
  <div class="absolute w-full h-full bg-black/50 z-0"></div>
  
  <!-- Content -->
  <div class="container h-full relative z-10">
    <div class="h-full flex items-center">
      <div class="w-full text-center">
        <h1 class="text-5xl font-bold text-white animate__animated animate__fadeInDown">Our Movie Collection</h1>
        <p class="text-xl text-white animate__animated animate__fadeInUp">Discover the latest blockbusters and timeless classics</p>
      </div>
    </div>
  </div>
</section>

<!-- Now Showing Section -->
<section class="container py-12" id="now-showing">
  <div class="text-center mb-12">
    <h2 class="text-3xl font-bold mb-2 animate__animated animate__fadeIn">Now Showing</h2>
    <p class="text-gray-500">Book tickets for the latest blockbusters</p>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @foreach($movies as $movie)
      @if($movie->status == 'now_showing')
      <div class="group relative h-full rounded-lg overflow-hidden shadow-lg transition-transform hover:scale-105">
        <img src="{{ asset('storage/' . $movie->poster_url) }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-4">
          <h5 class="text-white font-bold text-lg">{{ $movie->title }}</h5>
          <p class="text-gray-300 text-sm">{{ $movie->genre }}</p>
          <p class="text-gray-300 text-xs">{{ $movie->duration_minutes }} min | {{ $movie->rating }} <i class="fas fa-star text-yellow-400"></i></p>
          <div class="flex justify-between items-center mt-3">
            <a href="{{ route('booking') }}" class="bg-blue-600 text-white rounded px-3 py-1 text-sm hover:bg-blue-700 transition">Book Now</a>
          </div>
        </div>
      </div>
      @endif
    @endforeach
  </div>
</section>

<!-- Coming Soon Section -->
<section class="w-full bg-gray-800 py-12" id="coming-soon">
  <div class="container mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold mb-2 text-white animate__animated animate__fadeIn">Coming Soon</h2>
      <p class="text-gray-400">Get ready for these upcoming releases</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      @foreach($movies as $movie)
        @if($movie->status == 'upcoming')
        <div class="group relative h-[450px] rounded-lg overflow-hidden shadow-lg transition-transform hover:scale-105">
          <!-- Release date badge -->
          <div class="absolute top-2 right-2 bg-red-600 text-white text-xs px-2 py-1 rounded z-10">
            {{ \Carbon\Carbon::parse($movie->release_date)->format('M d') }}
          </div>
          
          <!-- Video trailer (hidden by default) -->
          <video muted loop class="absolute w-full h-full object-cover hidden group-hover:block" id="comingTrailer{{ $movie->id }}">
            <source src="{{ $movie->trailer_url ?? 'https://assets.mixkit.co/videos/preview/mixkit-a-man-watching-a-movie-on-a-screen-34501-large.mp4' }}" type="video/mp4">
          </video>
          
          <!-- Movie poster (hidden on hover) -->
          <img src="{{ asset('storage/' . $movie->poster_url) }}" alt="{{ $movie->title }}" class="w-full h-full object-cover group-hover:hidden">
          
          <!-- Overlay content (appears on hover) -->
          <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-4">
            <h5 class="text-white font-bold text-lg">{{ $movie->title }}</h5>
            <p class="text-gray-300 text-sm">{{ $movie->genre }} | {{ $movie->rating }} <i class="fas fa-star text-yellow-400"></i></p>
            <div class="flex justify-between items-center mt-3">
              <button class="text-white border border-white rounded px-3 py-1 text-sm hover:bg-white hover:text-black transition trailer-btn" 
                      data-trailer="comingTrailer{{ $movie->id }}">
                Trailer
              </button>
              <button class="bg-gray-600 text-white rounded px-3 py-1 text-sm hover:bg-gray-700 transition notify-btn">
                Notify Me
              </button>
            </div>
          </div>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</section>

<!-- Spacer to prevent footer overlap -->
<div class="h-12 bg-gray-800"></div>

<!-- JavaScript for trailer functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Trailer button functionality
    document.querySelectorAll('.trailer-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const trailerId = this.getAttribute('data-trailer');
            const trailer = document.getElementById(trailerId);
            
            // Pause all other trailers first
            document.querySelectorAll('video').forEach(vid => {
                if (vid.id !== trailerId) {
                    vid.pause();
                    const btn = document.querySelector(`[data-trailer="${vid.id}"]`);
                    if (btn) btn.textContent = 'Trailer';
                }
            });
            
            if (trailer.paused) {
                trailer.play();
                this.textContent = 'Pause';
            } else {
                trailer.pause();
                this.textContent = 'Trailer';
            }
        });
    });
    
    // Notify button functionality
    document.querySelectorAll('.notify-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            alert('We will notify you when this movie is available for booking!');
        });
    });
    
    // Pause trailers when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('video').forEach(video => {
            video.pause();
            const btn = document.querySelector(`[data-trailer="${video.id}"]`);
            if (btn) btn.textContent = 'Trailer';
        });
    });
});
</script>
@endsection