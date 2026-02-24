@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Biểu đồ Doanh thu -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Biểu đồ Doanh thu</h5>
                    <select id="revenueFilter" class="form-select form-select-sm w-auto ms-2">
                        <option value="daily" selected>Theo ngày</option>
                        <option value="monthly">Theo tháng</option>
                        <option value="yearly">Theo năm</option>
                    </select>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Biểu đồ Đơn hàng -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Biểu đồ Đơn hàng</h5>
                </div>
                <div class="card-body">
                    <canvas id="orderChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ trạng thái đơn -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Thống kê đơn hàng theo trạng thái</h5>
                </div>
                <div class="card-body" style="height: 250px;">
                    <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                        <canvas id="orderStatusChart" style="max-height: 200px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Đánh giá mới -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Đánh giá mới nhất</h5>
                </div>
                <div class="card-body">
                    @if($recentReviews->isEmpty())
                    <p>Chưa có đánh giá nào.</p>
                    @else
                    <ul class="list-group">
                        @foreach($recentReviews as $review)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $review->user->name }}</strong> đánh giá
                                <em>{{ $review->product->name }}</em>: <br>
                                "{{ $review->comment }}"
                            </div>
                            <span class="badge badge-primary badge-pill">{{ $review->rating }}/5 ★</span>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Biểu đồ trạng thái đơn hàng
const orderStatusChart = new Chart(document.getElementById('orderStatusChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($statusCounts->keys()) !!},
        datasets: [{
            label: 'Số đơn',
            data: {!! json_encode($statusCounts->values()) !!},
            backgroundColor: [
                '#007bff', '#28a745', '#ffc107', '#dc3545', '#6c757d', '#17a2b8'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true
    }
});

// Dữ liệu doanh thu
const revenueData = {
    daily: {
        labels: {!! json_encode($dailyRevenue->keys()) !!},
        data: {!! json_encode($dailyRevenue->values()) !!}
    },
    monthly: {
        labels: {!! json_encode($monthlyRevenue->keys()) !!},
        data: {!! json_encode($monthlyRevenue->values()) !!}
    },
    yearly: {
        labels: {!! json_encode($yearlyRevenue->keys()) !!},
        data: {!! json_encode($yearlyRevenue->values()) !!}
    }
};

// Biểu đồ Doanh thu
const revenueChart = new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: revenueData['daily'].labels,
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: revenueData['daily'].data,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: '#36A2EB',
            borderWidth: 2,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            },
            x: {
                ticks: {
                    maxRotation: 90,
                    minRotation: 45,
                }
            }
        }
    }
});

// Thay đổi filter doanh thu
document.getElementById('revenueFilter').addEventListener('change', function() {
    const type = this.value;
    revenueChart.data.labels = revenueData[type].labels;
    revenueChart.data.datasets[0].data = revenueData[type].data;
    revenueChart.update();
});

// Biểu đồ số đơn hàng
const orderChart = new Chart(document.getElementById('orderChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($monthlyRevenue->keys()) !!},
        datasets: [{
            label: 'Số đơn hàng',
            data: {!! json_encode($monthlyRevenue->map(fn($value) => rand(5, 50))->values()) !!},
            backgroundColor: '#28a745'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection
