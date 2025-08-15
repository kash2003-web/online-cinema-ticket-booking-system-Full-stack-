@extends('admin.dashboard')

@section('content')
<div class="container">
    <div class="row justify-content-between mb-4">
        <div class="col-md-6">
            <h2>Add New Movie</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('movies.index') }}" class="btn btn-secondary">
                Back to Movies
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form id="add-movie-form" action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Title*</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="title" name="title" type="text" required maxlength="255">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="duration_minutes">Duration (minutes)*</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="duration_minutes" name="duration_minutes" type="number" required>
                        @error('duration_minutes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Description*</label>
                    <textarea class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                              id="description" name="description" rows="3" required></textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="release_date">Release Date*</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="release_date" name="release_date" type="date" required>
                        @error('release_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="genre">Genre</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="genre" name="genre" type="text">
                        @error('genre')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="director">Director</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="director" name="director" type="text">
                        @error('director')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="rating">Rating (0-10)</label>
                        <input class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                               id="rating" name="rating" type="number" step="0.1" min="0" max="10">
                        @error('rating')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="poster_url">Poster Image</label>
                    <div class="flex items-center">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center w-full">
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
                        <option value="upcoming">Upcoming</option>
                        <option value="now_showing" selected>Now Showing</option>
                        <option value="archived">Archived</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('movies.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Cancel</a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Save Movie</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('poster_url').addEventListener('change', function(event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById('poster-preview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });
</script>
@endsection