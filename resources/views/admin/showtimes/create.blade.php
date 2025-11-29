@extends('admin.layouts.master')
@section('title', 'Tạo Lịch Chiếu Mới')

@section('content')
<div class="card shadow mb-4" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Xếp Lịch Chiếu</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.showtimes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label font-weight-bold">Chọn Phim:</label>
                <select name="movie_id" class="form-control">
                    @foreach($movies as $movie)
                        <option value="{{ $movie->id }}">{{ $movie->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label font-weight-bold">Chọn Phòng:</label>
                <select name="room_id" class="form-control">
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->type }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label font-weight-bold">Thời gian chiếu:</label>
                <input type="datetime-local" name="start_time" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label font-weight-bold">Giá vé (VNĐ):</label>
                <input type="number" name="price" class="form-control" value="80000" step="5000">
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('admin.showtimes.index') }}" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-primary">Lưu Lịch Chiếu</button>
            </div>
        </form>
    </div>
</div>
@endsection