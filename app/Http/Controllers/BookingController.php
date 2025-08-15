<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'showtime_id' => 'required|exists:showtimes,id',
        'standard_seats' => 'required|integer|min:0',
        'vip_seats' => 'required|integer|min:0',
        'total_amount' => 'required|numeric' // Add validation for total_amount
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => $validator->errors()->first()
        ], 422);
    }

    Showtime::findOrFail($request->showtime_id);

    // Verify the calculated total matches the received total
    $calculatedTotal = ($request->standard_seats * 200) + ($request->vip_seats * 350);
    if ($calculatedTotal != $request->total_amount) {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid total amount'
        ], 400);
    }

    try {
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'showtime_id' => $request->showtime_id,
            'standard_seats' => $request->standard_seats,
            'vip_seats' => $request->vip_seats,
            'total_amount' => $request->total_amount
        ]);

        return response()->json([
            'status' => 'success',
            'booking' => [
                'reference' => $booking->reference,
                'movie' => $booking->showtime->movie->title,
                'showtime' => $booking->showtime->start_time,
                'standard_seats' => $booking->standard_seats,
                'vip_seats' => $booking->vip_seats,
                'total_amount' => $booking->total_amount
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Booking failed. Please try again.'
        ], 500);
    }
}
}