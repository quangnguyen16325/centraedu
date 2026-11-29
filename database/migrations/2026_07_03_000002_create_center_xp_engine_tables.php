<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_xp_events')) {
            Schema::create('table_center_xp_events', function (Blueprint $table) {
                $table->id();
                $table->string('masv', 20);
                $table->unsignedBigInteger('center_lhp_id')->nullable();
                $table->string('source_type', 30);
                $table->unsignedBigInteger('source_id');
                $table->integer('points')->default(0);
                $table->timestamp('earned_at')->nullable();
                $table->json('meta_json')->nullable();
                $table->timestamps();
                $table->unique(['source_type', 'source_id', 'masv'], 'center_xp_source_student_unique');
                $table->index(['masv', 'earned_at']);
                $table->index(['center_lhp_id', 'earned_at']);
                $table->index(['source_type', 'earned_at']);
            });
        }

        if (!Schema::hasTable('table_center_xp_totals')) {
            Schema::create('table_center_xp_totals', function (Blueprint $table) {
                $table->id();
                $table->string('masv', 20)->unique();
                $table->integer('video_xp')->default(0);
                $table->integer('live_xp')->default(0);
                $table->integer('test_xp')->default(0);
                $table->integer('reward_xp')->default(0);
                $table->integer('total_xp')->default(0);
                $table->timestamp('last_synced_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('table_center_leaderboard_closings')) {
            Schema::create('table_center_leaderboard_closings', function (Blueprint $table) {
                $table->id();
                $table->string('period_type', 20);
                $table->date('period_start');
                $table->date('period_end');
                $table->string('status', 20)->default('closed');
                $table->timestamp('closed_at')->nullable();
                $table->timestamps();
                $table->unique(['period_type', 'period_start', 'period_end'], 'center_leaderboard_closing_period_unique');
            });
        }

        if (!Schema::hasTable('table_center_leaderboard_rewards')) {
            Schema::create('table_center_leaderboard_rewards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('closing_id');
                $table->string('masv', 20);
                $table->unsignedTinyInteger('rank');
                $table->integer('xp_total')->default(0);
                $table->string('achievement_code', 50)->nullable();
                $table->unsignedBigInteger('achievement_id')->nullable();
                $table->string('coupon_code', 50)->nullable();
                $table->unsignedBigInteger('coupon_id')->nullable();
                $table->string('reward_status', 30)->default('badge_only');
                $table->timestamp('awarded_at')->nullable();
                $table->timestamps();
                $table->unique(['closing_id', 'masv'], 'center_leaderboard_reward_student_unique');
                $table->unique(['closing_id', 'rank'], 'center_leaderboard_reward_rank_unique');
                $table->foreign('closing_id')->references('id')->on('table_center_leaderboard_closings')->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('table_center_reward_configs')) {
            Schema::create('table_center_reward_configs', function (Blueprint $table) {
                $table->id();
                $table->string('period_type', 20);
                $table->unsignedTinyInteger('rank');
                $table->string('achievement_code', 50)->nullable();
                $table->string('coupon_template_code', 50)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->unique(['period_type', 'rank'], 'center_reward_config_period_rank_unique');
            });
        }

        $this->seedDefaultRewardConfigs();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_leaderboard_rewards');
        Schema::dropIfExists('table_center_leaderboard_closings');
        Schema::dropIfExists('table_center_reward_configs');
        Schema::dropIfExists('table_center_xp_totals');
        Schema::dropIfExists('table_center_xp_events');
    }

    /**
     * Seed default reward configs.
     *
     * @return void
     */
    private function seedDefaultRewardConfigs(): void
    {
        if (!Schema::hasTable('table_center_reward_configs')) {
            return;
        }

        $achievementCodes = [
            'week' => 'top3_leaderboard_week',
            'month' => 'top3_leaderboard_month',
        ];

        foreach (['week', 'month'] as $periodType) {
            foreach ([1, 2, 3] as $rank) {
                DB::table('table_center_reward_configs')->updateOrInsert(
                    ['period_type' => $periodType, 'rank' => $rank],
                    [
                        'achievement_code' => $achievementCodes[$periodType],
                        'coupon_template_code' => null,
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
};
