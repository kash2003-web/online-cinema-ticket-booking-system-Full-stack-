<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Hall;

class HomeController extends Controller
{
    public function home()
    {
        $movies = Movie::all();
        $halls = Hall::all();
        return view('user.Home', compact('movies', 'halls'));
    }

    public function booking()
    {

        $movies = Movie::all();
        $showtimes = Showtime::all();

        return view('user.Booking', compact('movies', 'showtimes'));
    }
}
