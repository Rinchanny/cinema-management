<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Showtime extends Model
{
    use HasFactory;
    
    protected $fillable = ['movie_id', 'room_id', 'start_time', 'price'];

    // Suất chiếu thuộc về 1 phim
    public function movie() {
        return $this->belongsTo(Movie::class);
    }

    // Suất chiếu thuộc về 1 phòng
    public function room() {
        return $this->belongsTo(Room::class);
    }
}
