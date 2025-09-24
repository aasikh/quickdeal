<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Step 1: Add the column (nullable if needed)
            $table->unsignedBigInteger('category_id')->nullable();

            // Step 2: Add the foreign key constraint
            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop foreign key first, then the column
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
};