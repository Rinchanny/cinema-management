<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = ['room_id', 'row', 'number', 'type', 'is_active'];

    // Mối quan hệ: Một ghế thuộc về một phòng
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
