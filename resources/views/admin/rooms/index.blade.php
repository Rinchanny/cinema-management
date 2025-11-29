@extends('admin.layouts.master')
@section('title', 'Quản lý Phòng chiếu')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Danh sách Phòng chiếu</h1>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Thêm phòng mới</a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Tên phòng</th>
                        <th>Loại phòng</th>
                        <th>Tổng số ghế</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rooms as $room)
                    <tr>
                        <td>{{ $room->name }}</td>
                        <td><span class="badge badge-info">{{ $room->type }}</span></td>
                        <td>{{ $room->total_seats }} ghế</td>
                        <td>
                            <a href="#" class="btn btn-warning btn-sm">Sửa</a>
                            <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" style="display:inline-block">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection