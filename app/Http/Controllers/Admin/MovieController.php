<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::all();
        return view('admin.form.movie', compact('movies'));
    }

    public function create()
    {
        $movies = Movie::all();
        return view('admin.form.movieadd');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration_minutes' => 'required|integer',
            'release_date' => 'required|date',
            'genre' => 'nullable|string',
            'director' => 'nullable|string',
            'poster_url' => 'nullable|image|max:2048',
            'rating' => 'nullable|numeric|min:0|max:10',
            'status' => 'required|in:upcoming,now_showing,archived'
        ]);

    // Handle image upload
    if ($request->hasFile('poster_url')) {
        $imagePath = $request->file('poster_url')->store('movies', 'public');
        $validated['poster_url'] = $imagePath;
    }

        $movie = Movie::create($validated);
        return redirect()->route('movies.index')
                         ->with('success', 'Movie created successfully.');
    }

    public function edit(Movie $movie)
    {
        return view('admin.form.movieupdate', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'duration_minutes' => 'sometimes|integer',
            'release_date' => 'sometimes|date',
            'genre' => 'nullable|string',
            'director' => 'nullable|string',
            'poster_url' => 'nullable|image|max:2048',
            'rating' => 'nullable|numeric|min:0|max:10',
            'status' => 'sometimes|in:upcoming,now_showing,archived'
        ]);

    if ($request->hasFile('poster_url')) {
        $imagePath = $request->file('poster_url')->store('movies', 'public');
        $validated['poster_url'] = $imagePath;
    }

        $movie->update($validated);
        return redirect()->route('movies.index')
                         ->with('success', 'Movie updated successfully.');
    }

    public function destroy(Movie $movie)
    {
        if ($movie->poster_url) {
            $path = str_replace('/storage', 'public', $movie->poster_url);
            Storage::delete($path);
        }
        
        $movie->delete();
        return response()->json(null, 204);
    }
}