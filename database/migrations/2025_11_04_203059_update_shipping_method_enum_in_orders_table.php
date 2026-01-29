<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update shipping_method enum to add new values
        DB::statement("ALTER TABLE orders MODIFY COLUMN shipping_method ENUM('standard', 'express', 'economy', 'free', 'contact', 'pickup') DEFAULT 'standard'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE orders MODIFY COLUMN shipping_method ENUM('standard', 'express', 'economy') DEFAULT 'standard'");
    }
};
