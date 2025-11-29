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
    Schema::create('movies', function (Blueprint $table) {
        $table->id();
        
        // 1. Thông tin cơ bản
        $table->string('title');        // Tên phim (VD: Mai, Đào...)
        $table->text('description')->nullable(); // Mô tả nội dung
        $table->string('director')->nullable();  // Đạo diễn
        $table->string('actor')->nullable();     // Diễn viên chính
        $table->string('genre')->nullable();     // Thể loại (Hành động, Tình cảm...)
        
        // 2. Thông tin kỹ thuật
        $table->integer('duration');    // Thời lượng (phút)
        $table->date('release_date');   // Ngày khởi chiếu
        
        // 3. Media
        $table->string('poster')->nullable();      // Link ảnh bìa
        $table->string('trailer_url')->nullable(); // Link Youtube trailer
        
        // 4. Trạng thái (Quan trọng để lọc phim hiển thị trang chủ)
        // 1: Đang chiếu, 0: Sắp chiếu, 2: Ngưng chiếu
        $table->tinyInteger('status')->default(1); 
        
        $table->timestamps(); // Ngày tạo, ngày sửa
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
