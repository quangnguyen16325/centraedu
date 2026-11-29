<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_center_streaks', function (Blueprint $t) {
            $t->id();
            $t->string('masv', 20)->index();
            $t->date('check_date');
            $t->integer('streak_count')->default(1);
            $t->integer('xp_earned')->default(10);
            $t->timestamps();
            $t->unique(['masv', 'check_date']);
        });

        Schema::create('table_center_achievements', function (Blueprint $t) {
            $t->id();
            $t->string('code', 50)->unique();
            $t->string('name');
            $t->string('description')->nullable();
            $t->string('icon', 10)->default('🏆');
            $t->string('category', 30)->default('learning');
            $t->integer('xp_reward')->default(50);
            $t->json('conditions')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('table_center_user_achievements', function (Blueprint $t) {
            $t->id();
            $t->string('masv', 20)->index();
            $t->unsignedBigInteger('achievement_id');
            $t->dateTime('earned_at');
            $t->timestamps();
            $t->unique(['masv', 'achievement_id']);
        });

        Schema::create('table_center_notes', function (Blueprint $t) {
            $t->id();
            $t->string('masv', 20)->index();
            $t->unsignedBigInteger('lesson_id')->nullable();
            $t->unsignedBigInteger('center_lhp_id')->nullable();
            $t->integer('timestamp_sec')->nullable();
            $t->text('content');
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('table_center_bookmarks', function (Blueprint $t) {
            $t->id();
            $t->string('masv', 20)->index();
            $t->unsignedBigInteger('lesson_id');
            $t->unsignedBigInteger('center_lhp_id')->nullable();
            $t->timestamps();
            $t->unique(['masv', 'lesson_id']);
        });

        Schema::create('table_center_discussions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('center_lhp_id')->index();
            $t->unsignedBigInteger('lesson_id')->nullable();
            $t->string('author_masv', 20)->nullable();
            $t->unsignedBigInteger('author_gv_id')->nullable();
            $t->string('title');
            $t->text('body');
            $t->integer('votes')->default(0);
            $t->integer('reply_count')->default(0);
            $t->boolean('is_pinned')->default(false);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('table_center_discussion_replies', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('discussion_id')->index();
            $t->string('author_masv', 20)->nullable();
            $t->unsignedBigInteger('author_gv_id')->nullable();
            $t->text('body');
            $t->integer('votes')->default(0);
            $t->boolean('is_answer')->default(false);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('table_center_discussion_votes', function (Blueprint $t) {
            $t->id();
            $t->string('voteable_type', 50);
            $t->unsignedBigInteger('voteable_id');
            $t->string('masv', 20)->nullable();
            $t->unsignedBigInteger('gv_id')->nullable();
            $t->tinyInteger('value');
            $t->timestamps();
            $t->index(['voteable_type', 'voteable_id']);
        });

        DB::table('table_center_achievements')->insert([
            ['code' => 'first_login', 'name' => 'Bước đầu tiên', 'description' => 'Đăng nhập lần đầu', 'icon' => '🎯', 'category' => 'onboarding', 'xp_reward' => 10, 'conditions' => null, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'streak_3', 'name' => 'Kiên trì 3 ngày', 'description' => 'Học liên tiếp 3 ngày', 'icon' => '🔥', 'category' => 'streak', 'xp_reward' => 30, 'conditions' => json_encode(['streak' => 3]), 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'streak_7', 'name' => 'Chiến binh 7 ngày', 'description' => 'Học liên tiếp 7 ngày', 'icon' => '⚡', 'category' => 'streak', 'xp_reward' => 70, 'conditions' => json_encode(['streak' => 7]), 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'streak_30', 'name' => 'Huyền thoại 30 ngày', 'description' => 'Học liên tiếp 30 ngày', 'icon' => '👑', 'category' => 'streak', 'xp_reward' => 300, 'conditions' => json_encode(['streak' => 30]), 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'first_quiz', 'name' => 'Quiz đầu tiên', 'description' => 'Hoàn thành quiz đầu tiên', 'icon' => '📝', 'category' => 'learning', 'xp_reward' => 20, 'conditions' => null, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'perfect_quiz', 'name' => 'Hoàn hảo!', 'description' => 'Đạt 100% trong quiz', 'icon' => '💯', 'category' => 'learning', 'xp_reward' => 100, 'conditions' => null, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'top3_leaderboard', 'name' => 'Top 3', 'description' => 'Lọt top 3 bảng xếp hạng lớp', 'icon' => '🏅', 'category' => 'competition', 'xp_reward' => 150, 'conditions' => null, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'attendance_100', 'name' => 'Chuyên cần tuyệt đối', 'description' => '100% chuyên cần', 'icon' => '✅', 'category' => 'attendance', 'xp_reward' => 200, 'conditions' => null, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'first_note', 'name' => 'Ghi chép viên', 'description' => 'Tạo ghi chú đầu tiên', 'icon' => '📒', 'category' => 'engagement', 'xp_reward' => 15, 'conditions' => null, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'helpful_answer', 'name' => 'Người hữu ích', 'description' => 'Nhận 5 upvote cho câu trả lời', 'icon' => '💡', 'category' => 'community', 'xp_reward' => 50, 'conditions' => null, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_discussion_votes');
        Schema::dropIfExists('table_center_discussion_replies');
        Schema::dropIfExists('table_center_discussions');
        Schema::dropIfExists('table_center_bookmarks');
        Schema::dropIfExists('table_center_notes');
        Schema::dropIfExists('table_center_user_achievements');
        Schema::dropIfExists('table_center_achievements');
        Schema::dropIfExists('table_center_streaks');
    }
};
