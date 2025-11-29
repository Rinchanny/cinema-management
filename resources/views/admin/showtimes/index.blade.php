@extends('admin.layouts.master')
@section('title', 'Quản lý Lịch chiếu')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Danh sách Lịch chiếu</h1>
    <a href="{{ route('admin.showtimes.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tạo lịch mới</a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Tên Phim</th>
                        <th>Phòng chiếu</th>
                        <th>Thời gian</th>
                        <th>Giá vé</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($showtimes as $item)
                    <tr>
                        <td class="font-weight-bold text-primary">{{ $item->movie->title }}</td>
                        <td>{{ $item->room->name }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->start_time)->format('H:i - d/m/Y') }}
                        </td>
                        <td>{{ number_format($item->price) }} đ</td>
                        <td>
                             <form action="{{ route('admin.showtimes.destroy', $item->id) }}" method="POST" style="display:inline-block">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa lịch chiếu này?')">Xóa</button>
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