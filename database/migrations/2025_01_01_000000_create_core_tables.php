<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('email', 160)->unique();
            $t->string('phone', 30)->nullable()->unique();
            $t->enum('role', ['admin','teacher','student','parent']);
            $t->unsignedBigInteger('telegram_user_id')->nullable()->index();
            $t->string('password_hash', 255)->nullable();
            $t->enum('status', ['active','inactive'])->default('active')->index();
            $t->timestamps();
        });

        Schema::create('classes', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('level', 50)->nullable()->index();
            $t->integer('year')->nullable()->index();
            $t->timestamps();
        });

        Schema::create('subjects', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('code', 30)->nullable()->unique();
            $t->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete()->index();
            $t->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained('users')->cascadeOnDelete()->index();
            $t->foreignId('class_id')->constrained('classes')->cascadeOnDelete()->index();
            $t->string('status', 20)->default('active')->index();
            $t->timestamps();
            $t->unique(['student_id','class_id']);
        });

        Schema::create('schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('class_id')->constrained('classes')->cascadeOnDelete()->index();
            $t->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete()->index();
            $t->foreignId('teacher_id')->constrained('users')->cascadeOnDelete()->index();
            $t->tinyInteger('day_of_week'); // 1..7
            $t->time('start_time');
            $t->time('end_time');
            $t->timestamps();
            $t->index(['class_id','day_of_week','start_time']);
        });

        Schema::create('grades', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained('users')->cascadeOnDelete()->index();
            $t->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete()->index();
            $t->string('exam_name', 120);
            $t->decimal('score', 5, 2);
            $t->decimal('max_score', 5, 2)->default(20);
            $t->timestamp('published_at')->nullable()->index();
            $t->timestamps();
        });

        Schema::create('attendance', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained('users')->cascadeOnDelete()->index();
            $t->foreignId('class_id')->constrained('classes')->cascadeOnDelete()->index();
            $t->date('date')->index();
            $t->enum('status', ['present','absent','late'])->index();
            $t->string('notes', 255)->nullable();
            $t->timestamps();
            $t->unique(['student_id','class_id','date']);
        });

        Schema::create('notifications', function (Blueprint $t) {
            $t->id();
            $t->string('type', 50)->index();
            $t->json('payload_json');
            $t->string('status', 20)->default('queued')->index();
            $t->timestamp('scheduled_at')->nullable()->index();
            $t->timestamp('sent_at')->nullable();
            $t->timestamps();
        });

        Schema::create('bot_settings', function (Blueprint $t) {
            $t->id();
            $t->string('key', 120)->unique();
            $t->json('value_json');
            $t->timestamp('updated_at')->nullable()->index();
        });

        Schema::create('api_logs', function (Blueprint $t) {
            $t->id();
            $t->string('method', 10);
            $t->string('path', 255)->index();
            $t->smallInteger('status_code')->index();
            $t->string('ip', 45)->nullable();
            $t->unsignedBigInteger('user_id')->nullable()->index();
            $t->json('meta_json')->nullable();
            $t->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_logs');
        Schema::dropIfExists('bot_settings');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('attendance');
        Schema::dropIfExists('grades');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('users');
    }
};
