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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique(); // Ensures unique URLs for SEO
            // authors.id must exist first and be an indexed unsigned BIGINT (typically defined with $table->id()).
            $table->foreignId('author_id')->constrained('authors')->cascadeOnDelete();
            $table->text('content');
            $table->string('image')->nullable(); // Perfect for storing the image file path
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // Links to categories table securely
            $table->text('meta_description');
            $table->string('meta_title');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
