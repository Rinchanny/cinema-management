@extends('admin.layouts.master')

@section('title', 'Thêm phim mới')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thêm phim mới</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tên phim:</label>
                        <input type="text" name="title" class="form-control" placeholder="Nhập tên phim..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Đạo diễn:</label> <input type="text" name="director" class="form-control" placeholder="Nhập tên đạo diễn...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Diễn viên:</label>
                        <input type="text" name="actor" class="form-control" placeholder="Nhập tên các diễn viên...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Thể loại:</label>
                        <input type="text" name="genre" class="form-control" placeholder="VD: Hành động, Hài...">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Thời lượng (phút):</label>
                            <input type="number" name="duration" class="form-control" value="90">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ngày khởi chiếu:</label>
                            <input type="date" name="release_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Poster phim (Ảnh):</label> <input type="file" name="poster" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Link Trailer (Youtube):</label>
                        <input type="text" name="trailer_url" class="form-control" placeholder="https://youtube.com/...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái:</label>
                        <select name="status" class="form-control">
                            <option value="1">Đang chiếu</option>
                            <option value="0">Sắp chiếu</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Mô tả nội dung:</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Nội dung tóm tắt phim..."></textarea>
                </div>
            </div>

            <div class="text-center">
                <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Quay lại</a>
                <button type="submit" class="btn btn-primary">Lưu phim</button>
            </div>
        </form>
    </div>
</div>
@endsection