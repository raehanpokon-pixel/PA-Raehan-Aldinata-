<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 80)->default('Berita Sekolah');
            $table->text('excerpt')->nullable();
            $table->longText('body');
            $table->string('image_path')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'published_at']);
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->longText('body');
            $table->string('status', 20)->default('draft');
            $table->date('published_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'published_at']);
        });

        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('category', 80)->default('Akademik');
            $table->text('description')->nullable();
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('location')->nullable();
            $table->string('status', 20)->default('published');
            $table->timestamps();
            $table->index(['status', 'event_date']);
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('category', 80)->default('Kegiatan');
            $table->string('image_path');
            $table->text('caption')->nullable();
            $table->timestamps();
        });

        Schema::create('teacher_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('full_name');
            $table->string('nip', 40)->nullable()->unique();
            $table->string('position')->default('Guru');
            $table->string('subject')->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('bio')->nullable();
            $table->string('status', 20)->default('Aktif');
            $table->timestamps();
            $table->index(['status', 'position']);
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homeroom_teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('nis', 30)->nullable()->unique();
            $table->string('nisn', 20)->nullable()->unique();
            $table->string('class_name', 30);
            $table->string('gender', 10)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('status', 20)->default('Aktif');
            $table->timestamps();
            $table->index(['class_name', 'status']);
        });

        Schema::create('spmb_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('registration_number', 40)->unique();
            $table->string('nisn', 10)->unique();
            $table->string('nik', 16)->unique();
            $table->string('full_name');
            $table->string('birth_place');
            $table->date('birth_date');
            $table->string('gender', 1);
            $table->string('religion', 30);
            $table->string('origin_school');
            $table->text('address');
            $table->string('father_name');
            $table->string('father_job');
            $table->string('mother_name');
            $table->string('mother_job');
            $table->string('whatsapp_number', 30);
            $table->string('registration_path', 30);
            $table->string('doc_kk_path');
            $table->string('doc_akta_path');
            $table->string('doc_ijazah_path');
            $table->string('doc_photo_path');
            $table->boolean('agreement')->default(false);
            $table->string('status', 30)->default('Menunggu');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 30);
            $table->string('category', 40);
            $table->longText('message');
            $table->string('status', 20)->default('Baru');
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('extracurricular_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('nisn', 30);
            $table->string('class_name', 30);
            $table->string('parent_phone', 30);
            $table->string('first_choice', 80);
            $table->string('second_choice', 80)->nullable();
            $table->text('motivation')->nullable();
            $table->boolean('agreement')->default(false);
            $table->string('status', 20)->default('Menunggu');
            $table->timestamps();
            $table->index(['class_name', 'status']);
        });

        Schema::create('student_suggestions', function (Blueprint $table) {
            $table->id();
            $table->string('student_name')->nullable();
            $table->string('class_name', 30);
            $table->string('category', 40);
            $table->longText('message');
            $table->boolean('is_anonymous')->default(false);
            $table->string('status', 20)->default('Baru');
            $table->timestamps();
        });

        Schema::create('tahfiz_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('class_level', 10);
            $table->string('memorization_level', 40)->nullable();
            $table->string('parent_phone', 30);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('Menunggu');
            $table->timestamps();
        });

        Schema::create('teaching_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->string('weekday', 15);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('subject', 100);
            $table->string('class_name', 30);
            $table->string('room', 50)->nullable();
            $table->timestamps();
            $table->index(['teacher_id', 'weekday']);
        });

        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('type', 20);
            $table->string('class_name', 30);
            $table->date('deadline')->nullable();
            $table->longText('description')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamps();
            $table->index(['teacher_id', 'class_name', 'type']);
        });

        Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->date('attendance_date');
            $table->string('status', 15);
            $table->string('note')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'attendance_date']);
            $table->index(['teacher_id', 'attendance_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_attendances');
        Schema::dropIfExists('learning_materials');
        Schema::dropIfExists('teaching_schedules');
        Schema::dropIfExists('tahfiz_registrations');
        Schema::dropIfExists('student_suggestions');
        Schema::dropIfExists('extracurricular_registrations');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('spmb_registrations');
        Schema::dropIfExists('students');
        Schema::dropIfExists('teacher_profiles');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('agendas');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('news_posts');
    }
};