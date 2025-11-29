<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('showtimes', function (Blueprint $table) {
        $table->id();
        
        // Liên kết: Suất chiếu phải thuộc về 1 Phim và 1 Phòng
        $table->foreignId('movie_id')->constrained()->onDelete('cascade');
        $table->foreignId('room_id')->constrained()->onDelete('cascade');
        
        $table->dateTime('start_time'); // Thời gian bắt đầu (Ngày + Giờ)
        $table->integer('price');       // Giá vé cơ bản (VD: 80.000đ)
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('showtimes');
    }
};
