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
    Schema::create('rooms', function (Blueprint $table) {
        $table->id(); // idPhong
        $table->string('name'); // tenPhong (VD: Phòng 1, Phòng IMAX)
        $table->integer('total_seats')->default(0); // sucChua (Tổng số ghế)
        $table->string('type')->nullable(); // loaiPhong (VD: 2D, 3D, IMAX)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
