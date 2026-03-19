<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blogs')) {
            // Fix blog images that don't have the blogs/ prefix
            DB::table('blogs')
                ->whereNotNull('image')
                ->where('image', 'NOT LIKE', 'blogs/%')
                ->where('image', 'NOT LIKE', 'blog-images/%')
                ->update([
                    'image' => DB::raw("CONCAT('blogs/', image)"),
                ]);

            // Fix blog-images/ to blogs/
            DB::table('blogs')
                ->whereNotNull('image')
                ->where('image', 'LIKE', 'blog-images/%')
                ->update([
                    'image' => DB::raw("REPLACE(image, 'blog-images/', 'blogs/')"),
                ]);
        }

        if (Schema::hasTable('products')) {
            // Fix product images that don't have the products/ prefix
            DB::table('products')
                ->whereNotNull('image')
                ->where('image', 'NOT LIKE', 'products/%')
                ->update([
                    'image' => DB::raw("CONCAT('products/', image)"),
                ]);
        }
    }

    public function down(): void
    {
        // Rollback logic if needed
        if (Schema::hasTable('blogs')) {
            DB::table('blogs')
                ->whereNotNull('image')
                ->where('image', 'LIKE', 'blogs/%')
                ->update([
                    'image' => DB::raw("REPLACE(image, 'blogs/', '')"),
                ]);
        }

        if (Schema::hasTable('products')) {
            DB::table('products')
                ->whereNotNull('image')
                ->where('image', 'LIKE', 'products/%')
                ->update([
                    'image' => DB::raw("REPLACE(image, 'products/', '')"),
                ]);
        }
    }
};
