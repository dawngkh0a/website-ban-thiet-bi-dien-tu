@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title"><i class="fas fa-list"></i> Danh sách danh mục</h3>
            <div class="card-tools">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Thêm mới
                </a>
            </div>
        </div>
        <div class="card-body table-responsive p-2">
            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th width="30%">Tên danh mục</th>
                        <th width="30%">Slug</th>
                        <th width="15%">Hình ảnh</th>
                        <th width="10%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td class="text-center">
                            <img src="{{ asset('/storage/app/' . $category->image) }}" width="80" class="img-thumbnail"></td>
                        <td>
                            <a href="{{ route('admin.categories.edit', ['id' => $category->id]) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có muốn xóa {{ $category->name }} không?')">
                                    <i class="fas fa-trash-alt"></i> 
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
