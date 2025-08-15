<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function home()
    {
        return view('user.Home');
    }

    public function movie()
    {
        $movies = Movie::all();
        return view('user.Movie', compact('movies'));
    }

        public function booking()
    {
        return view('user.Booking');
    }

        public function deal()
    {
        return view('user.Offer');
    }

        public function about()
    {
        return view('user.home');
    }

        public function contact()
    {
        return view('user.Contact');
    }

        public function FAQ()
    {
        return view('user.FAQ');
    }
}
