<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_exam_attempt')) {
            return;
        }

        Schema::table('table_center_exam_attempt', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_exam_attempt', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('exam_id');
            }

            if (!Schema::hasColumn('table_center_exam_attempt', 'participant_type')) {
                $table->string('participant_type', 20)->default('student')->after('user_id');
            }

            if (!Schema::hasColumn('table_center_exam_attempt', 'lead_id')) {
                $table->unsignedBigInteger('lead_id')->nullable()->after('masv');
            }

            if (!Schema::hasColumn('table_center_exam_attempt', 'guest_access_token')) {
                $table->string('guest_access_token', 64)->nullable()->after('lead_id');
            }
        });

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement('ALTER TABLE table_center_exam_attempt MODIFY masv VARCHAR(20) NULL');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('table_center_exam_attempt')) {
            return;
        }

        Schema::table('table_center_exam_attempt', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_exam_attempt', 'guest_access_token')) {
                $table->dropColumn('guest_access_token');
            }

            if (Schema::hasColumn('table_center_exam_attempt', 'lead_id')) {
                $table->dropColumn('lead_id');
            }

            if (Schema::hasColumn('table_center_exam_attempt', 'participant_type')) {
                $table->dropColumn('participant_type');
            }

            if (Schema::hasColumn('table_center_exam_attempt', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }
};
