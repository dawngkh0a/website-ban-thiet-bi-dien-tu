<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('reviews', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // người đánh giá
        $table->unsignedBigInteger('product_id'); // sản phẩm được đánh giá
        $table->tinyInteger('rating')->unsigned(); // điểm đánh giá, ví dụ: 1-5 sao
        $table->text('comment')->nullable(); // nội dung đánh giá
        $table->timestamps();

        // Khóa ngoại
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reviews');
    }
}
