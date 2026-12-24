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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('author_id')->constrained('authors')->restrictOnDelete();
            $table->foreignId('publisher_id')->constrained('publishers')->restrictOnDelete();
            $table->string('title', 255)->index();
            $table->string('slug', 255)->unique();
            $table->string('isbn', 20)->unique()->nullable()->index();
            $table->smallInteger('publication_year')->nullable();
            $table->integer('pages')->nullable();
            $table->string('language', 50)->default('Indonesia');
            $table->string('shelf_location', 50)->nullable();
            $table->text('synopsis')->nullable();
            $table->string('cover_image', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
