@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title"><i class="fas fa-shopping-cart"></i> Danh sách đơn hàng</h3>
    </div>
    <div class="card-body">
        <!-- Form lọc trạng thái -->
        <form method="GET" action="{{ route('admin.orders') }}" class="form-inline mb-3">
            <label class="mr-2 font-weight-bold">Lọc theo trạng thái:</label>
            <select name="order_statuses_id" class="form-control mr-2" onchange="this.form.submit()">
                <option value="">-- Tất cả trạng thái --</option>
                @foreach($statuses as $status)
                <option value="{{ $status->id }}" {{ request('order_statuses_id') == $status->id ? 'selected' : '' }}>
                    {{ $status->name }}
                </option>
                @endforeach
            </select>
        </form>

        <table class="table table-striped table-bordered table-hover">
            <thead class="bg-light">
                <tr>
                    <th>#</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Địa chỉ</th>
                    <th>Số điện thoại</th>
                    <th>Ngày đặt hàng</th>
                    <th>Hành động</th>
                    <th class="text-center">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ number_format($order->total_price, 2) }} VNĐ</td>
                    <td>
                        <span
                            class="badge {{ $order->orderStatus && $order->orderStatus->id == 1 ? 'bg-success' : 'bg-warning' }}">
                            {{ $order->orderStatus ? $order->orderStatus->name : 'Chưa xác định' }}
                        </span>

                    </td>
                    <td>{{ $order->shipping_address }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-sm btn-warning"><i
                                class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST"
                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-info btn-sm toggle-details" data-id="{{ $order->id }}">
                            <i class="fas fa-plus"></i>
                        </button>
                    </td>
                </tr>

                <!-- Hàng chi tiết sản phẩm (ẩn mặc định) -->
                <tr class="order-details order-{{ $order->id }}" style="display: none;">
                    <td colspan="10">
                        <div class="card card-info">
                            <div class="card-header">
                                <h5 class="card-title"><i class="fas fa-box"></i> Chi tiết sản phẩm</h5>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Sản phẩm</th>
                                            <th>Số lượng</th>
                                            <th>Giá</th>
                                            <th>Tổng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($order->orderDetails->isNotEmpty())
                                        @foreach($order->orderDetails as $detail)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $detail->product ? $detail->product->name : 'Không xác định' }}</td>
                                            <td>{{ $detail->quantity }}</td>
                                            <td>{{ number_format($detail->price, 2) }} VNĐ</td>
                                            <td>{{ number_format($detail->quantity * $detail->price, 2) }} VNĐ</td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="5" class="text-center">Không có sản phẩm nào trong đơn hàng này
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Script hiển thị/ẩn chi tiết -->
<script>
document.querySelectorAll('.toggle-details').forEach(button => {
    button.addEventListener('click', function() {
        let orderId = this.getAttribute('data-id');
        let detailsRow = document.querySelector('.order-' + orderId);
        if (detailsRow.style.display === 'none') {
            detailsRow.style.display = 'table-row';
            this.innerHTML = '<i class="fas fa-minus"></i>';
            this.classList.replace('btn-info', 'btn-danger');
        } else {
            detailsRow.style.display = 'none';
            this.innerHTML = '<i class="fas fa-plus"></i>';
            this.classList.replace('btn-danger', 'btn-info');
        }
    });
});
</script>
@endsection