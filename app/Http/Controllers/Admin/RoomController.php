<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // Lấy danh sách phòng mới nhất
    $rooms = \App\Models\Room::latest()->get();
    return view('admin.rooms.index', compact('rooms'));
}

public function create()
{
    // Trả về form thêm mới
    return view('admin.rooms.create');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // 1. Validate dữ liệu
    $request->validate([
        'name' => 'required',
        'row_count' => 'required|integer|min:1', // Số lượng hàng ghế (Ví dụ: 10 hàng)
        'seats_per_row' => 'required|integer|min:1', // Số ghế mỗi hàng (Ví dụ: 12 ghế)
    ]);

    // 2. Tạo Phòng trước
    $room = \App\Models\Room::create([
        'name' => $request->name,
        'type' => $request->type,
        'total_seats' => $request->row_count * $request->seats_per_row, // Tự tính tổng số ghế
    ]);

    // 3. Chạy vòng lặp tạo Ghế tự động
    // Duyệt qua từng hàng (Row)
    for ($i = 1; $i <= $request->row_count; $i++) {
        // Chuyển số thành chữ cái (1->A, 2->B, 3->C...)
        $rowLabel = chr(64 + $i); 

        // Duyệt qua từng ghế trong hàng (Number)
        for ($j = 1; $j <= $request->seats_per_row; $j++) {
            \App\Models\Seat::create([
                'room_id' => $room->id,
                'row' => $rowLabel, // Hàng A, B...
                'number' => $j,     // Ghế 1, 2...
                'type' => 'normal', // Mặc định là ghế thường
            ]);
        }
    }

    return redirect()->route('admin.rooms.index')->with('success', 'Đã tạo phòng và sơ đồ ghế thành công!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
