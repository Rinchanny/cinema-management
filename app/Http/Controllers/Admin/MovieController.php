<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // Lấy tất cả phim, sắp xếp mới nhất lên đầu
    $movies = \App\Models\Movie::latest()->get();
    
    // Trả về view kèm biến $movies
    return view('admin.movies.index', compact('movies'));
}

    /**
     * Show the form for creating a new resource.
     */
    // 1. Hàm hiển thị form thêm mới
public function create()
{
    return view('admin.movies.create');
}

// 2. Hàm xử lý lưu dữ liệu vào Database
public function store(Request $request)
{
    // Lấy toàn bộ dữ liệu gửi lên
    $data = $request->all();

    // Xử lý upload ảnh (Nếu có chọn ảnh)
    if ($request->hasFile('poster')) {
        // Lưu ảnh vào thư mục public/movies
        $file = $request->file('poster');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('movies'), $filename);
        
        // Lưu đường dẫn vào database
        $data['poster'] = 'movies/' . $filename;
    }

    // Tạo phim mới
    \App\Models\Movie::create($data);

    // Quay lại trang danh sách và thông báo thành công
    return redirect()->route('admin.movies.index')->with('success', 'Thêm phim thành công!');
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
