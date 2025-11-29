<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'description', 
        'director', 
        'actor', 
        'genre', 
        'duration', 
        'release_date', 
        'poster', 
        'trailer_url', 
        'status'
    ];

    // --- THÊM ĐOẠN NÀY VÀO ĐÂY ---
    // Mối quan hệ: Một bộ phim có nhiều suất chiếu
    public function showtimes() {
        return $this->hasMany(Showtime::class);
    }
}