<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('author')->nullable();
            $table->string('isbn', 30)->nullable();
            $table->string('category', 30)->default('bse');
            $table->string('class_level', 20)->nullable();
            $table->unsignedSmallInteger('pages')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_path')->nullable();
            $table->string('file_path');
            $table->unsignedBigInteger('downloads')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('draft');
            $table->timestamps();
            $table->index(['status', 'category', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_books');
    }
};