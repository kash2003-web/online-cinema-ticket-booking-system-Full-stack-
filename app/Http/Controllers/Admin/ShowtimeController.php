<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Hall;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ShowtimeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $showtimes = Showtime::with(['movie', 'hall'])
        ->orderBy('start_time', 'asc')
        ->paginate(10);

    // Add these lines to get movies and halls for filters
    $movies = Movie::all(); 
    $halls = Hall::all();

    return view('admin.form.showtime', compact('showtimes', 'movies', 'halls'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $movies = Movie::where('status', 'now_showing')->get();
        $halls = Hall::all();
        
        return view('admin.form.showtimeadd', compact('movies', 'halls'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'movie_id' => 'required|exists:movies,id',
        'hall_id' => 'required|exists:halls,id',
        'start_time' => 'required|date_format:H:i',
        // Add other fields you have in your form
    ]);

    $movie = Movie::findOrFail($validated['movie_id']);
    
    // Create full datetime objects for comparison
    $startDateTime = Carbon::parse($validated['start_time']);
    $endDateTime = $startDateTime->copy()->addMinutes($movie->duration_minutes + 30);

    // Check for hall availability (updated query)
    $conflictingShowtime = Showtime::where('hall_id', $validated['hall_id'])
        ->where(function($query) use ($startDateTime, $endDateTime) {
            $query->whereTime('start_time', '<', $endDateTime->format('H:i:s'))
                  ->whereHas('movie', function($q) use ($startDateTime) {
                      $q->whereRaw("ADDTIME(start_time, SEC_TO_TIME((duration_minutes + 30)*60)) > ?", 
                          [$startDateTime->format('H:i:s')]);
                  });
        })
        ->exists();

    if ($conflictingShowtime) {
        return back()->withErrors(['hall_id' => 'The hall is already booked during this time slot.']);
    }

    Showtime::create($validated);

    return redirect()->route('showtimes.index')
        ->with('success', 'Showtime created successfully.');
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Showtime $showtime)
    {
        $movies = Movie::where('status', 'now_showing')->get();
        $halls = Hall::all();

        return view('admin.form.showtimeupdate', compact('showtime', 'movies', 'halls'));
    }

/**
 * Update the specified resource in storage.
 */
public function update(Request $request, Showtime $showtime)
{
    $validated = $request->validate([
        'movie_id' => 'required|exists:movies,id',
        'hall_id' => 'required|exists:halls,id',
        'start_time' => 'required|date_format:H:i',
    ]);

    $movie = Movie::findOrFail($validated['movie_id']);
    
    // Create full datetime objects for comparison
    $startDateTime = Carbon::parse($validated['start_time']);
    $endDateTime = $startDateTime->copy()->addMinutes($movie->duration_minutes + 30);

    // Check for hall availability, excluding the current showtime
    $conflictingShowtime = Showtime::where('hall_id', $validated['hall_id'])
        ->where('id', '!=', $showtime->id)
        ->where(function($query) use ($startDateTime, $endDateTime) {
            $query->whereTime('start_time', '<', $endDateTime->format('H:i:s'))
                  ->whereHas('movie', function($q) use ($startDateTime) {
                      $q->whereRaw("ADDTIME(start_time, SEC_TO_TIME((duration_minutes + 30)*60)) > ?", 
                          [$startDateTime->format('H:i:s')]);
                  });
        })
        ->exists();

    if ($conflictingShowtime) {
        return back()->withErrors(['hall_id' => 'The hall is already booked during this time slot.']);
    }

    // Update the showtime
    $showtime->update($validated);

    return redirect()->route('showtimes.index')
        ->with('success', 'Showtime updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
