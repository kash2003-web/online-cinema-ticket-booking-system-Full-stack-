<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HallController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\ShowtimeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Auth;

Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if (!$user) {
        return redirect()->route('login');
    }

    // Check if user has admin role using Spatie Permissions
    if ($user->hasRole('admin')) {
        return view('admin.dashboard');
    }

 // otherwise redirect normal user to home
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard'); //rq user , check and filter details , send it in to controller-middleware
// Routes for authenticated users
Route::middleware('auth')->group(function () {

      // User profile routes
// Show the profile edit form (GET request)
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

// Update the profile details (PATCH request)
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

// Delete the profile/account (DELETE request)
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // booking routes
   // Store a new booking (when user submits booking form)
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');

// Download the booked ticket using reference number
Route::get('/ticket/{reference}', [HomeController::class, 'downloadTicket'])
    ->name('booking.ticket');

// Check seat availability for a specific showtime
Route::get('/booking/{showtime}/availability', [HomeController::class, 'checkAvailability']);

    
});

// public routes
Route::post('/generate-ticket', [PdfController::class, 'generateTicket']);

// Admin resource routes.//automatically create CRUD routes for movies, users, halls, showtimes, bookings
Route::resource('movies', MovieController::class); // CRUD for movies
Route::resource('users', AdminUserController::class); // CRUD for admin users
Route::resource('halls', HallController::class); // CRUD for halls
Route::resource('showtimes', ShowtimeController::class); // CRUD for showtimes
Route::resource('bookings', AdminBookingController::class); // CRUD for bookings
Route::resource('dashboards', DashboardController::class);


// Toggle showtime status (active/inactive)
Route::post('/showtimes/{showtime}/toggle-status', [ShowtimeController::class, 'toggleStatus'])
    ->name('showtimes.toggle-status');


Route::get('/home', [UserController::class, 'home'])->name('home');
Route::get('/movie', [UserController::class, 'movie'])->name('movie');

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/booking', [HomeController::class, 'booking'])->name('booking');


Route::get('/offer', function () {
    return view('user.Offer');
})->name('offer');

Route::get('/about', function () {
    return view('user.About');
})->name('about');

Route::get('/contact', function () {
    return view('user.Cantact');
})->name('contact');

Route::get('/FAQ', function () {
    return view('user.FAQ');
})->name('FAQ');

// Contact
Route::get('/contact', function () {
    return view('user.Contact');
})->name('contact');

//terms
Route::get('/privacy', function () {
    return view('user.privacy');
})->name('privacy');


require __DIR__.'/auth.php';
