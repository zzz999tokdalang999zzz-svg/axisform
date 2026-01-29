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
        // Add manager and staff roles to ENUM
        \DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('customer', 'admin', 'manager', 'staff', 'seller', 'partner', 'affiliate') NOT NULL DEFAULT 'customer'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back (remove manager and staff)
        \DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('customer', 'admin', 'seller', 'partner', 'affiliate') NOT NULL DEFAULT 'customer'");
    }
};
