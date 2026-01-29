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
        Schema::table('orders', function (Blueprint $table) {
            // Drop old shipping columns if they exist
            if (Schema::hasColumn('orders', 'shipping_province')) {
                $table->dropColumn('shipping_province');
            }
            if (Schema::hasColumn('orders', 'shipping_district')) {
                $table->dropColumn('shipping_district');
            }
            if (Schema::hasColumn('orders', 'shipping_ward')) {
                $table->dropColumn('shipping_ward');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_province')->nullable();
            $table->string('shipping_district')->nullable();
            $table->string('shipping_ward')->nullable();
        });
    }
};
