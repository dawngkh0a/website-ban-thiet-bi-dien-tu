<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_id')->constrained()->onDelete('cascade'); // Khách hàng đặt hàng
            $table->foreignId('order_statuses_id')->constrained()->onDelete('cascade'); // Trạng thái đơn hàng
            $table->decimal('total_price', 10, 2); // Tổng tiền đơn hàng
            $table->string('shipping_address'); // Địa chỉ giao hàng
            $table->string('phone'); // Số điện thoại khách hàng
            $table->text('notes')->nullable(); // Ghi chú đơn hàng
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
