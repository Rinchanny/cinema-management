<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <-- Nhớ thêm dòng này để kiểm tra đăng nhập
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\ShowtimeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. TRANG CHỦ (Xử lý điều hướng thông minh)
Route::get('/', function () {
    // Nếu người dùng ĐÃ đăng nhập
    if (Auth::check()) {
        // Nếu là Admin -> Chuyển thẳng vào trang quản lý phim
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.movies.index');
        }
        // Nếu là Khách -> Chuyển vào Dashboard của khách
        return redirect()->route('dashboard');
    }

    // Nếu CHƯA đăng nhập -> Hiện trang Welcome mặc định
    return view('welcome');
});

// 2. DASHBOARD CHO KHÁCH (Mặc định của Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. CÁC ROUTE PROFILE (Mặc định của Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. KHU VỰC ADMIN
// Gom nhóm: Phải đăng nhập + Có tiền tố 'admin' + Tên route bắt đầu bằng 'admin.'
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Quản lý phim: http://127.0.0.1:8000/admin/movies
    Route::resource('movies', MovieController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('showtimes', ShowtimeController::class);
    
});

require __DIR__.'/auth.php';