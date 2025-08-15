<?php

// app/Models/Booking.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;   // Laravel factory use krnna (testing / seeding purposes)

    protected $fillable = [  //   Columns that are allowed for mass assignment (C in CRUD)
        'reference',
        'user_id',
        'showtime_id',
        'standard_seats',
        'vip_seats',
        'total_amount',
        'status'
    ];

    protected static function boot()
    {
        parent::boot(); //Boot method runs automatically on model events (creating, updating, deleting)


        static::creating(function ($booking) {
            $booking->reference = $booking->generateReference();
        });
    }

    public function generateReference()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $result = '';
        
        for ($i = 0; $i < 8; $i++) {
            $result .= $chars[rand(0, strlen($chars) - 1)];
        }
        
        return $result;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }

    public function movie()
    {
        return $this->hasOneThrough(Movie::class, Showtime::class);
    }
}