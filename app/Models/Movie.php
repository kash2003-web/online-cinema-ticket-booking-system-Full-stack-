<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = [
        'title', 'description', 'duration_minutes', 'release_date',
        'genre', 'director', 'cast', 'poster_url', 'trailer_url',
        'rating', 'status'
    ];

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }

    public function scopeNowShowing($query)
    {
        return $query->where('status', 'now_showing')
                    ->where('release_date', '<=', now());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
                    ->where('release_date', '>', now());
    }
}