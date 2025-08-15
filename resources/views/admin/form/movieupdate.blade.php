@extends('admin.dashboard')

@section('content')
<div class="container">
    <div class="row justify-content-between mb-4">
        <div class="col-md-6">
            <h2>Edit Movie: {{ $movie->title }}</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('movies.index') }}" class="btn btn-secondary">
                Back to Movies
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form id="edit-movie-form" action="{{ route('movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Title*</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="title" name="title" type="text" value="{{ old('title', $movie->title) }}" required maxlength="255">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="duration_minutes">Duration (minutes)*</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="duration_minutes" name="duration_minutes" type="number" value="{{ old('duration_minutes', $movie->duration_minutes) }}" required>
                        @error('duration_minutes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Description*</label>
                    <textarea class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                              id="description" name="description" rows="3" required>{{ old('description', $movie->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="release_date">Release Date*</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
       id="release_date" name="release_date" type="date" 
       value="{{ old('release_date', $movie->release_date ? \Carbon\Carbon::parse($movie->release_date)->format('Y-m-d') : '') }}" 
       required>
                        @error('release_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="genre">Genre</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="genre" name="genre" type="text" value="{{ old('genre', $movie->genre) }}">
                        @error('genre')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="director">Director</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="director" name="director" type="text" value="{{ old('director', $movie->director) }}">
                        @error('director')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="rating">Rating (0-10)</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="rating" name="rating" type="number" step="0.1" min="0" max="10" value="{{ old('rating', $movie->rating) }}">
                        @error('rating')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="poster_url">Poster Image</label>
                    <div class="flex items-center">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center w-full">
                            @if($movie->poster_url)
                                <div class="mb-3">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Current Poster</label>
                                    <img src="{{ asset('storage/' . $movie->poster_url) }}" alt="Current poster" class="max-h-40 mx-auto">
                                    <label class="flex items-center justify-center mt-2">
                                        <input type="checkbox" name="remove_poster" class="mr-2">
                                        <span class="text-sm text-gray-600">Remove current poster</span>
                                    </label>
                                </div>
                            @endif
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-500">Drag and drop your file here or click to browse</p>
                            <input class="hidden" id="poster_url" name="poster_url" type="file" accept="image/*">
                            <button type="button" onclick="document.getElementById('poster_url').click()" class="mt-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm">
                                Select File
                            </button>
                            <div class="mt-2">
                                <img id="poster-preview" src="#" alt="Poster preview" class="d-none max-h-40">
                            </div>
                        </div>
                    </div>
                    @error('poster_url')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="status">Status*</label>
                    <select class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                            id="status" name="status" required>
                        <option value="upcoming" {{ old('status', $movie->status) == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="now_showing" {{ old('status', $movie->status) == 'now_showing' ? 'selected' : '' }}>Now Showing</option>
                        <option value="archived" {{ old('status', $movie->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('movies.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Cancel</a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Update Movie</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Preview new poster image when selected
    document.getElementById('poster_url').addEventListener('change', function(event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById('poster-preview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });

    // Basic form validation
    document.getElementById('edit-movie-form').addEventListener('submit', function(e) {
        const requiredFields = ['title', 'duration_minutes', 'description', 'release_date', 'status'];
        let isValid = true;
        
        requiredFields.forEach(field => {
            const element = document.getElementById(field);
            const value = element.value.trim();
            if (!value) {
                isValid = false;
                element.classList.add('border-red-500');
            } else {
                element.classList.remove('border-red-500');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields');
        }
    });
</script>
@endsection