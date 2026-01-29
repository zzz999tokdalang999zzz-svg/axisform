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
        // Add cloudinary_public_id to products table
        Schema::table('products', function (Blueprint $table) {
            $table->string('cloudinary_public_id')->nullable()->after('anh_sanpham');
        });

        // Add cloudinary_public_id to review_images table
        Schema::table('review_images', function (Blueprint $table) {
            $table->string('cloudinary_public_id')->nullable()->after('image_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('cloudinary_public_id');
        });

        Schema::table('review_images', function (Blueprint $table) {
            $table->dropColumn('cloudinary_public_id');
        });
    }
};
