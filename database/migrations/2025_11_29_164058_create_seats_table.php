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
    Schema::create('seats', function (Blueprint $table) {
        $table->id(); // idGhe
        $table->foreignId('room_id')->constrained()->onDelete('cascade'); // Liên kết với bảng rooms
        
        $table->string('row'); // Hàng ghế (A, B, C...)
        $table->integer('number'); // Số ghế (1, 2, 3...)
        $table->string('type')->default('normal'); // loaiGhe (normal/vip)
        $table->boolean('is_active')->default(true); // trangThai (Có hỏng hay không?)
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
