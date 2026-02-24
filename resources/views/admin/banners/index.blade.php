@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-images"></i> Quản lý Banner</h3>
            <a href="{{ route('admin.banners.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Thêm mới
            </a>
        </div>

        <div class="card-body">
            <table id="bannersTable" class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Tiêu đề</th>
                        <th>Hình ảnh</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($banners as $index => $banner)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $banner->name }}</td>
                        <td>
                            <img src="{{ asset('storage/app/' . $banner->thumb) }}" class="img-thumbnail" width="80">
                        </td>
                        <td>
                            <span class="badge {{ $banner->active ? 'bg-success' : 'bg-danger' }}">
                                {{ $banner->active ? 'Hoạt động' : 'Không hoạt động' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $banner->id }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <form id="delete-form-{{ $banner->id }}" 
                                  action="{{ route('admin.banners.delete', $banner->id) }}" 
                                  method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">
                {{ $banners->links() }}
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#bannersTable').DataTable({
            "ordering": false,
            "lengthMenu": [5, 10, 25, 50],
            "language": {
                "search": "Tìm kiếm:",
                "lengthMenu": "Hiển thị _MENU_ bản ghi",
                "info": "Hiển thị _START_ đến _END_ của _TOTAL_ bản ghi",
                "paginate": {
                    "first": "Đầu",
                    "last": "Cuối",
                    "next": "Tiếp",
                    "previous": "Trước"
                }
            }
        });

        $(".btn-delete").click(function() {
            let id = $(this).data("id");
            if (confirm("Bạn có chắc muốn xóa banner này?")) {
                document.getElementById("delete-form-" + id).submit();
            }
        });
    });
</script>
@endsection
