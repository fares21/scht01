<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        // مؤشرات إضافية وتحسينات أداء (يمكن توسيعها لاحقاً)
        Schema::table('users', function (Blueprint $t) {
            $t->index(['role','status']);
        });

        Schema::table('grades', function (Blueprint $t) {
            $t->index(['student_id','published_at']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropIndex(['users_role_status_index']);
        });
        Schema::table('grades', function (Blueprint $t) {
            $t->dropIndex(['grades_student_id_published_at_index']);
        });
    }
};
