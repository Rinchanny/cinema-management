<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'total_seats', 'type'];

    // Mối quan hệ: Một phòng có nhiều ghế
    public function seats()
    {
        return $this->hasMany(Seat::class);
    }
    public function showtimes() {
        return $this->hasMany(Showtime::class);
}}