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
        if (Schema::hasTable('table_center_user_achievements') && !Schema::hasColumn('table_center_user_achievements', 'earned_count')) {
            Schema::table('table_center_user_achievements', function (Blueprint $table) {
                $table->unsignedInteger('earned_count')->default(1)->after('earned_at');
            });

            DB::table('table_center_user_achievements')
                ->whereNull('earned_count')
                ->update(['earned_count' => 1]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_user_achievements') && Schema::hasColumn('table_center_user_achievements', 'earned_count')) {
            Schema::table('table_center_user_achievements', function (Blueprint $table) {
                $table->dropColumn('earned_count');
            });
        }
    }
};
