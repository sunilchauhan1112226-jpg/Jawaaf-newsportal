\<?php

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
        Schema::table('articles', function (Blueprint $table) {
            // 1. Drop the foreign key constraint link first
            $table->dropForeign(['category_id']);

            // 2. Safely drop the old column completely
            $table->dropColumn('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Re-add the column if you ever roll back this migration
            $table->foreignId('category_id')->nullable()->constrained();
        });
    }
};
