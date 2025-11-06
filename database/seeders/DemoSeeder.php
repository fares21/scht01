<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // مستخدمون أساسيون
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin',
            'email' => 'admin@school.tld',
            'phone' => '0550000000',
            'role' => 'admin',
            'password_hash' => Hash::make('password'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $teacherId = DB::table('users')->insertGetId([
            'name' => 'Teacher One',
            'email' => 'teacher@school.tld',
            'phone' => '0550000001',
            'role' => 'teacher',
            'password_hash' => Hash::make('password'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $studentId = DB::table('users')->insertGetId([
            'name' => 'Student One',
            'email' => 'student@school.tld',
            'phone' => '0550000002',
            'role' => 'student',
            'password_hash' => Hash::make('password'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $parentId = DB::table('users')->insertGetId([
            'name' => 'Parent One',
            'email' => 'parent@school.tld',
            'phone' => '0550000003',
            'role' => 'parent',
            'password_hash' => Hash::make('password'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // الصف والمواد
        $classId = DB::table('classes')->insertGetId([
            'name' => '1AS-A',
            'level' => '1AS',
            'year' => 2025,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $mathId = DB::table('subjects')->insertGetId([
            'name' => 'Mathematics',
            'code' => 'MATH-1',
            'class_id' => $classId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // تسجيل الطالب في الصف
        DB::table('enrollments')->insert([
            'student_id' => $studentId,
            'class_id' => $classId,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // جدول حصص
        DB::table('schedules')->insert([
            'class_id' => $classId,
            'subject_id' => $mathId,
            'teacher_id' => $teacherId,
            'day_of_week' => 1,
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // علامة اختبار
        DB::table('grades')->insert([
            'student_id' => $studentId,
            'subject_id' => $mathId,
            'exam_name' => 'Midterm',
            'score' => 15.5,
            'max_score' => 20,
            'published_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // حضور اليوم
        DB::table('attendance')->insert([
            'student_id' => $studentId,
            'class_id' => $classId,
            'date' => now()->toDateString(),
            'status' => 'present',
            'notes' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // إعدادات البوت (قابلة للتعديل من لوحة الإدارة)
        DB::table('bot_settings')->insert([
            'key' => 'webhook_url',
            'value_json' => json_encode(['url' => '']),
            'updated_at' => now(),
        ]);
    }
}
