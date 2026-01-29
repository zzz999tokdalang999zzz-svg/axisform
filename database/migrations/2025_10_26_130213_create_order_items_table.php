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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to orders table
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // Foreign key to products table (nullable in case product is deleted)
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            
            // Product snapshot (store at time of order in case product changes/deleted)
            $table->string('product_name');
            $table->string('product_image')->nullable();
            $table->string('product_sku')->nullable();
            
            // Quantity and pricing
            $table->integer('quantity')->unsigned();
            $table->decimal('unit_price', 15, 2); // Price per unit at time of order
            $table->decimal('subtotal', 15, 2); // quantity * unit_price
            
            // Optional: discount per item
            $table->decimal('discount_amount', 15, 2)->default(0);
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index('order_id');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
