<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('anh_sanpham');
            $table->string('loai_sanpham');
            $table->string('thuong_hieu');
            $table->string('ten_sanpham');
            $table->string('kich_thuoc');
            $table->string('chat_lieu');
            $table->decimal('gia', 10, 2);
            $table->text('mo_ta')->nullable();
            $table->integer('so_luong')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
