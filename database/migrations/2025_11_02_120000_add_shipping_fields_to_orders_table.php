<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Thêm shipping fields vào orders table
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Phương thức vận chuyển
            if (!Schema::hasColumn('orders', 'shipping_method')) {
                $table->enum('shipping_method', ['standard', 'express', 'economy'])
                      ->default('standard')
                      ->after('payment_method');
            }
            
            // Phí vận chuyển
            if (!Schema::hasColumn('orders', 'shipping_fee')) {
                $table->decimal('shipping_fee', 10, 2)
                      ->default(0)
                      ->after('shipping_method');
            }
            
            // Địa chỉ giao hàng chi tiết
            if (!Schema::hasColumn('orders', 'shipping_address')) {
                $table->text('shipping_address')
                      ->nullable()
                      ->after('shipping_fee');
            }
            
            // Quận/Huyện
            if (!Schema::hasColumn('orders', 'district')) {
                $table->string('district', 100)
                      ->nullable()
                      ->after('shipping_address');
            }
            
            // Tỉnh/Thành phố
            if (!Schema::hasColumn('orders', 'province')) {
                $table->string('province', 100)
                      ->nullable()
                      ->after('district');
            }
            
            // Khoảng cách (km) - optional, có thể tính sau
            if (!Schema::hasColumn('orders', 'distance_km')) {
                $table->decimal('distance_km', 8, 2)
                      ->nullable()
                      ->after('province')
                      ->comment('Khoảng cách từ kho đến địa chỉ giao hàng');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_method',
                'shipping_fee',
                'shipping_address',
                'district',
                'province',
                'distance_km'
            ]);
        });
    }
};
