<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Movie;
use App\Models\Booking;
use App\Models\Hall;
use App\Models\Showtime;
use Carbon\Carbon;

class DashboardController extends Controller
{
public function index()
{
    return view('admin.form.dashboard', [
        // Movie counts
        'nowShowingCount' => Movie::where('status', 'now_showing')->count(),
        'upcomingCount' => Movie::where('status', 'upcoming')->count(),
        
        // User counts
        'totalUsers' => User::count(),
        'adminCount' => User::role('admin')->count(),
        'customerCount' => User::role('customer')->count(),
        
        // Booking counts
        'totalBookings' => Booking::count(),
        'todayBookings' => Booking::whereDate('created_at', today())->count(),
        'recentBookings' => Booking::with(['user', 'showtime.movie'])
                                ->latest()
                                ->take(5)
                                ->get(),
        
        // Hall and Showtime counts
        'hallCount' => Hall::count(),
        'showtimeCount' => Showtime::count(),
        'todayShowtimes' => Showtime::whereDate('created_at', today())->count(),
        
        // Recent activity
        'recentMovies' => Movie::latest()->take(3)->get(),
    ]);
}
}