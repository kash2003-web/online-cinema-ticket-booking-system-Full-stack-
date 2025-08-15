@extends('admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Showtime</h2>
        <a href="{{ route('showtimes.index') }}" class="btn btn-secondary bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i> Back to Showtimes
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        @if ($errors->any())
            <div class="alert alert-danger bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                <h3 class="font-bold mb-2">Please fix the following issues:</h3>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('showtimes.update', $showtime->id) }}" method="POST" id="showtime-form">
            @csrf
            @method('PUT')
            
            <!-- Movie and Hall Selection -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="movie_id">Movie*</label>
                    <select class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                            id="movie_id" name="movie_id" required>
                        <option value="">Select a Movie</option>
                        @foreach($movies as $movie)
                            <option value="{{ $movie->id }}" 
                                data-duration="{{ $movie->duration_minutes }}"
                                {{ old('movie_id', $showtime->movie_id) == $movie->id ? 'selected' : '' }}>
                                {{ $movie->title }} ({{ $movie->duration_minutes }} mins)
                            </option>
                        @endforeach
                    </select>
                    @error('movie_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="hall_id">Cinema Hall*</label>
                    <select class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                            id="hall_id" name="hall_id" required>
                        <option value="">Select a Hall</option>
                        @foreach($halls as $hall)
                            <option value="{{ $hall->id }}" {{ old('hall_id', $showtime->hall_id) == $hall->id ? 'selected' : '' }}>
                                {{ $hall->name }} (Capacity: {{ $hall->capacity }})
                            </option>
                        @endforeach
                    </select>
                    @error('hall_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Showtime Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="show_date">Show Date*</label>
                    <input class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           id="show_date" name="show_date" type="date" 
                           value="{{ old('show_date', \Carbon\Carbon::parse($showtime->start_time)->format('g:i A')) }}" 
                           min="{{ date('Y-m-d') }}" required>
                    @error('show_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="start_time">Start Time*</label>
                    <input class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                           id="start_time" name="start_time" type="time" 
                           value="{{ old('show_date', \Carbon\Carbon::parse($showtime->start_time)->format('g:i A')) }}" required>
                    @error('start_time')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end gap-4 pt-4 border-t">
                <button type="reset" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition duration-200">
                    Reset
                </button>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200 flex items-center">
                    <i class="fas fa-save mr-2"></i> Update Showtime
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('showtime-form');
    const movieSelect = document.getElementById('movie_id');
    const showDateInput = document.getElementById('show_date');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');

    // Calculate end time when movie or start time changes
    function calculateEndTime() {
        if (!movieSelect.value || !startTimeInput.value) return;

        const durationMinutes = parseInt(movieSelect.options[movieSelect.selectedIndex].dataset.duration);
        const [hours, minutes] = startTimeInput.value.split(':').map(Number);
        
        let endTime = new Date();
        if (showDateInput.value) {
            endTime = new Date(showDateInput.value);
        }
        endTime.setHours(hours, minutes + durationMinutes);
        
        // Format to HH:MM
        const endHours = endTime.getHours().toString().padStart(2, '0');
        const endMinutes = endTime.getMinutes().toString().padStart(2, '0');
        endTimeInput.value = `${endHours}:${endMinutes}`;
    }

    // Set minimum date to today
    showDateInput.min = new Date().toISOString().split('T')[0];

    // Event listeners
    movieSelect.addEventListener('change', calculateEndTime);
    startTimeInput.addEventListener('change', calculateEndTime);
    showDateInput.addEventListener('change', calculateEndTime);

    // Initial calculation
    calculateEndTime();

    // Form validation
    form.addEventListener('submit', function(e) {
        const requiredFields = ['movie_id', 'hall_id', 'show_date', 'start_time'];
        let isValid = true;
        
        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field.value) {
                field.classList.add('border-red-500');
                isValid = false;
            } else {
                field.classList.remove('border-red-500');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields');
        }
    });
});
</script>
@endsection