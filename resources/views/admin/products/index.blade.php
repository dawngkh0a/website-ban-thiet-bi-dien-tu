@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title"><i class="fas fa-list"></i> Danh sách sản phẩm</h3>
            <div class="card-tools">
                <a href="{{ route('admin.products.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Thêm mới
                </a>
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th width="15%">Tên sản phẩm</th>
                        <th width="10%">Danh mục</th>
                        <th width="10%">Thương hiệu</th>
                        <th width="20%">Mô tả sản phẩm</th>
                        <th width="10%">Giá</th>
                        <th width="5%">Kho</th>
                        <th width="35%">Hình ảnh</th>
                        <th width="15%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $key => $item)
                    <tr>
                        <td>{{ ($products->currentPage() - 1) * $products->perPage() + $key + 1 }}</td>
                        <td class="text-truncate" style="max-width: 200px;">{{ $item->name }}</td>
                        <td>{{ optional($item->category)->name ?? 'Không có'}}</td>
                        <td>{{ optional($item->brand)->name ?? 'Không có' }}</td>
                        <td class="text-truncate" style="max-width: 200px;">{{ $item->description }}</td>
                        <td>{{ number_format($item->price, 0, ',', '.') }}đ</td>
                        <td>{{ $item->stock }}</td>
                        <td class="text-center">
                            @if ($item->images->isNotEmpty())
                            <img src="{{ asset('storage/app/' . $item->images->first()->image_path) }}" width="80"
                                class="img-thumbnail" />
                            @else
                            <img src="{{ asset('storage/app/default-image.jpg') }}" width="80" class="img-thumbnail" />
                            <!-- Ảnh mặc định nếu không có ảnh -->
                            @endif
                        </td>
                        <td class="text-center">
                        <a href="{{ route('admin.products.edit', ['id' => $item->id, 'page' => request('page', 1)]) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.delete', ['id' => $item->id]) }}" method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm {{ $item->name }}?');">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="page" value="{{ request('page', 1) }}">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <nav class="d-flex justify-content-between pt-2 mb-2" aria-label="Page navigation">
                <!-- Prev -->
                <ul class="pagination mb-0">
                    <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $products->previousPageUrl() ?? '#' }}">
                            <i class="fas fa-angle-left me-1"></i> Trước
                        </a>
                    </li>
                </ul>

                <!-- Số trang -->
                <ul class="pagination mb-0">
                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $products->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                    @endforeach
                </ul>

                <!-- Next -->
                <ul class="pagination mb-0">
                    <li class="page-item {{ $products->hasMorePages() ? '' : 'disabled' }}">
                        <a class="page-link" href="{{ $products->nextPageUrl() ?? '#' }}">
                            Tiếp <i class="fas fa-angle-right ms-1"></i>
                        </a>
                    </li>
                </ul>
            </nav>

        </div>
    </div>
    @endsection