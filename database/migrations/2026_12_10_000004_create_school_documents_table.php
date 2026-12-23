<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('slug', 100)->unique();
            $table->string('title');
            $table->string('category', 80)->default('Umum');
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->unsignedBigInteger('downloads')->default(0);
            $table->string('status', 20)->default('draft');
            $table->timestamps();
            $table->index(['status', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_documents');
    }
};