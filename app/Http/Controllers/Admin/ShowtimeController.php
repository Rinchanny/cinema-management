<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Showtime;
use App\Models\Movie;
use App\Models\Room;

class ShowtimeController extends Controller
{
    public function index()
    {
        // Lấy danh sách lịch chiếu, kèm theo thông tin Phim và Phòng
        $showtimes = Showtime::with(['movie', 'room'])->latest()->get();
        return view('admin.showtimes.index', compact('showtimes'));
    }

    public function create()
    {
        // Lấy danh sách Phim và Phòng để đưa vào select box
        $movies = Movie::all();
        $rooms = Room::all();
        return view('admin.showtimes.create', compact('movies', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'movie_id' => 'required',
            'room_id' => 'required',
            'start_time' => 'required',
            'price' => 'required|numeric',
        ]);

        Showtime::create($request->all());

        return redirect()->route('admin.showtimes.index')->with('success', 'Đã tạo lịch chiếu thành công!');
    }
    
    // Hàm xóa (nếu cần)
    public function destroy(Showtime $showtime)
    {
        $showtime->delete();
        return back()->with('success', 'Đã xóa lịch chiếu!');
    }
}