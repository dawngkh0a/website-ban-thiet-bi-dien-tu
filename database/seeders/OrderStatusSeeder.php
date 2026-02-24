<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderStatus;

class OrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $order_statuses_id = ['Chờ xác nhận', 'Đang xử lý ','Đang vận chuyển', 'Đã giao', 'Đã hủy', 'Hoàn tiền'];

        foreach ($order_statuses_id as $status) {
            OrderStatus::firstOrCreate(['name' => $status]);
        }
    }
}

