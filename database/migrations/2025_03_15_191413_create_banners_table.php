<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banners', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->string('name_slug', 255)->unique();
                $table->string('url', 255)->nullable();
                $table->string('thumb', 255)->nullable();
                $table->unsignedTinyInteger('sort_by')->default(0);
                $table->boolean('active')->default(1);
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
        Schema::dropIfExists('banners');
    }
}
