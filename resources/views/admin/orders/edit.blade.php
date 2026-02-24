@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Chi tiết đơn hàng</div>
    <div class="card-body">

        <!-- Thông tin khách hàng -->
        <div class="mb-3">
            <label class="form-label">Khách hàng</label>
            <input type="text" class="form-control" value="{{ $order->user->name }}" disabled />
        </div>

        <!-- Tổng tiền -->
        <div class="mb-3">
            <label class="form-label">Tổng tiền</label>
            <input type="text" class="form-control" value="{{ number_format($order->total_price, 0) }} VNĐ" disabled />
        </div>

        <!-- Địa chỉ -->
        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" class="form-control" value="{{ $order->shipping_address }}" disabled />
        </div>

        <!-- Số điện thoại -->
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" class="form-control" value="{{ $order->phone }}" disabled />
        </div>

        <!-- Ghi chú -->
        <div class="mb-3">
            <label class="form-label">Ghi chú</label>
            <textarea class="form-control" disabled>{{ $order->notes }}</textarea>
        </div>

        <!-- Form chỉ để chỉnh sửa trạng thái -->
        <form action="{{ route('admin.orders.update', ['id' => $order->id]) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="order_statuses_id" class="form-label">Trạng thái</label>
                <select class="form-control" id="order_statuses_id" name="order_statuses_id">
                    @foreach($status as $s)
                    <option value="{{ $s->id }}" {{ $order->order_statuses_id == $s->id ? 'selected' : '' }}>
                        {{ $s->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật trạng thái</button>
            <a href="{{ route('admin.orders',['page' => request('page')]) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </form>
    </div>
</div>
@endsection