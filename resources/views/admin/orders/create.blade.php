@extends('layouts.app')
@section('content')
<div class="card">
    <div class="card-header">Tạo đơn hàng mới</div>
    <div class="card-body">
        <form action="{{ route('admin.orders.create') }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="user_id">Khách hàng</label>
                <select class="form-control" id="user_id" name="user_id" required>
                    <option value="">Chọn khách hàng</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="total_price">Tổng tiền</label>
                <input type="number" class="form-control" id="total_price" name="total_price" required />
            </div>
            <div class="mb-3">
                <label class="form-label" for="status_id">Trạng thái</label>
                <select class="form-control" id="status_id" name="status_id" required>
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}">{{ $status->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="shipping_address">Địa chỉ giao hàng</label>
                <input type="text" class="form-control" id="shipping_address" name="shipping_address" required />
            </div>
            <div class="mb-3">
                <label class="form-label" for="phone">Số điện thoại</label>
                <input type="text" class="form-control" id="phone" name="phone" required />
            </div>
            <div class="mb-3">
                <label class="form-label" for="notes">Ghi chú</label>
                <textarea class="form-control" id="notes" name="notes"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Tạo đơn hàng</button>
        </form>
    </div>
</div>
@endsection