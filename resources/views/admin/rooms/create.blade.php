@extends('admin.layouts.master')
@section('title', 'Thêm Phòng Chiếu')

@section('content')
<div class="card shadow mb-4" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thêm Phòng Chiếu & Tạo Ghế Tự Động</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.rooms.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tên phòng:</label>
                <input type="text" name="name" class="form-control" placeholder="VD: Phòng 01, Phòng IMAX..." required>
            </div>

            <div class="mb-3">
                <label class="form-label">Loại phòng:</label>
                <select name="type" class="form-control">
                    <option value="2D">2D</option>
                    <option value="3D">3D</option>
                    <option value="IMAX">IMAX</option>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-danger">Số hàng ghế:</label>
                    <input type="number" name="row_count" class="form-control" placeholder="VD: 10 hàng" min="1" required>
                    <small class="text-muted">Hệ thống sẽ tạo hàng từ A, B, C...</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-danger">Số ghế mỗi hàng:</label>
                    <input type="number" name="seats_per_row" class="form-control" placeholder="VD: 12 ghế" min="1" required>
                    <small class="text-muted">Hệ thống sẽ tạo ghế số 1, 2, 3...</small>
                </div>
            </div>

            <hr>
            <div class="text-center">
                <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-primary">Lưu & Tạo Ghế</button>
            </div>
        </form>
    </div>
</div>
@endsection