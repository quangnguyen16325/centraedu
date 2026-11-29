<?php

use Illuminate\Database\Migrations\Migration;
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
        if (!Schema::hasTable('table_center_achievements')) {
            return;
        }

        $achievements = [
            [
                'code' => 'top3_leaderboard_week',
                'name' => 'Top 3 tuần',
                'description' => 'Lọt Top 3 bảng xếp hạng tuần',
                'icon' => '🏆',
                'category' => 'competition',
                'xp_reward' => 150,
                'conditions' => null,
                'is_active' => 1,
            ],
            [
                'code' => 'top3_leaderboard_month',
                'name' => 'Top 3 tháng',
                'description' => 'Lọt Top 3 bảng xếp hạng tháng',
                'icon' => '🏅',
                'category' => 'competition',
                'xp_reward' => 300,
                'conditions' => null,
                'is_active' => 1,
            ],
        ];

        foreach ($achievements as $achievement) {
            DB::table('table_center_achievements')->updateOrInsert(
                ['code' => $achievement['code']],
                $achievement + [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        if (!Schema::hasTable('table_center_reward_configs')) {
            return;
        }

        DB::table('table_center_reward_configs')
            ->where('period_type', 'week')
            ->where('achievement_code', 'top3_leaderboard')
            ->update([
                'achievement_code' => 'top3_leaderboard_week',
                'updated_at' => now(),
            ]);

        DB::table('table_center_reward_configs')
            ->where('period_type', 'month')
            ->where('achievement_code', 'top3_leaderboard')
            ->update([
                'achievement_code' => 'top3_leaderboard_month',
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_reward_configs')) {
            DB::table('table_center_reward_configs')
                ->where('achievement_code', 'top3_leaderboard_week')
                ->update([
                    'achievement_code' => 'top3_leaderboard',
                    'updated_at' => now(),
                ]);

            DB::table('table_center_reward_configs')
                ->where('achievement_code', 'top3_leaderboard_month')
                ->update([
                    'achievement_code' => 'top3_leaderboard',
                    'updated_at' => now(),
                ]);
        }

        if (Schema::hasTable('table_center_achievements')) {
            DB::table('table_center_achievements')
                ->whereIn('code', ['top3_leaderboard_week', 'top3_leaderboard_month'])
                ->delete();
        }
    }
};
