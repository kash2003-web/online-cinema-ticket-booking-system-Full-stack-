@extends('admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Hall</h2>
        <a href="{{ route('halls.index') }}" class="btn btn-secondary bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i> Back to Halls
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        @if ($errors->any())
            <div class="alert alert-danger bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="hall-form" action="{{ route('halls.update', $hall->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Basic Information Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="name">Hall Name*</label>
                    <input class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                        id="name" name="name" type="text" value="{{ old('name', $hall->name) }}" required>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="location">Location*</label>
                    <input class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                        id="location" name="location" type="text" value="{{ old('location', $hall->location) }}" required>
                </div>
            </div>

            <!-- Contact Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="contact_number">Contact Number*</label>
                    <input class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                        id="contact_number" name="contact_number" type="tel" value="{{ old('contact_number', $hall->contact_number) }}" required>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="image">Hall Image</label>
                    <input class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                        id="image" name="image" type="file" accept="image/*">
                    <p class="text-sm text-gray-500 mt-1">Accepted formats: jpeg, png, jpg, gif. Max size: 2MB</p>
                    
                    @if($hall->image)
                        <div class="mt-2">
                            <label class="block text-gray-700 font-medium mb-1">Current Image</label>
                            <img src="{{ asset('storage/' . $hall->image) }}" alt="Current hall image" class="h-20 w-20 object-cover rounded">
                            <label class="flex items-center mt-2">
                                <input type="checkbox" name="remove_image" class="mr-2">
                                <span class="text-sm text-gray-600">Remove current image</span>
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Description Section -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2" for="description">Description</label>
                <textarea class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                    id="description" name="description" rows="4">{{ old('description', $hall->description) }}</textarea>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end gap-4 pt-4 border-t">
                <a href="{{ route('halls.index') }}" class="px-6 py-2 border rounded-lg text-gray-700 hover:bg-gray-100 transition duration-200">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200">
                    <i class="fas fa-save mr-2"></i> Update Hall
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Basic form validation
    document.getElementById('hall-form').addEventListener('submit', function(e) {
        const requiredFields = ['name', 'location', 'contact_number'];
        let isValid = true;
        
        requiredFields.forEach(field => {
            const value = document.getElementById(field).value.trim();
            if (!value) {
                isValid = false;
                document.getElementById(field).classList.add('border-red-500');
            } else {
                document.getElementById(field).classList.remove('border-red-500');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields');
        }
    });
</script>
@endsection