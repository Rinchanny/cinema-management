@extends('admin.layouts.master')

@section('title', 'Danh sách Phim')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Danh sách Phim</h1>
        <a href="{{ route('admin.movies.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Thêm phim mới
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <thead>
    <tr>
        <th>#</th>
        <th>Poster</th> <th>Tên phim</th>
        <th>Thời lượng</th>
        <th>Ngày chiếu</th>
        <th>Trạng thái</th> <th>Hành động</th>
    </tr>
</thead>
                    </thead>
                    <tbody>
    @foreach($movies as $movie)
    <tr>
        <td>{{ $loop->iteration }}</td> <td>
            @if($movie->poster)
                <img src="{{ asset($movie->poster) }}" width="60" class="img-thumbnail" alt="Poster">
            @else
                <span class="text-muted">Không có ảnh</span>
            @endif
        </td>

        <td class="font-weight-bold">{{ $movie->title }}</td>
        
        <td>{{ $movie->duration }} phút</td>
        
        <td>{{ \Carbon\Carbon::parse($movie->release_date)->format('d/m/Y') }}</td>
        
        <td>
            @if($movie->status == 1)
                <span class="badge badge-success">Đang chiếu</span>
            @elseif($movie->status == 0)
                <span class="badge badge-warning">Sắp chiếu</span>
            @else
                <span class="badge badge-secondary">Ngưng chiếu</span>
            @endif
        </td>

        <td>
            <a href="#" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
            
            <form action="{{ route('admin.movies.destroy', $movie->id) }}" method="POST" style="display:inline-block">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Bạn chắc chắn muốn xóa phim này?')">
                    <i class="fas fa-trash"></i>
                </button>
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