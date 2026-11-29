<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add result email tracking columns.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_exam_attempt')) {
            return;
        }

        if (!Schema::hasColumn('table_center_exam_attempt', 'result_email_sent')) {
            Schema::table('table_center_exam_attempt', function (Blueprint $table) {
                $table->boolean('result_email_sent')->default(false)->after('submitted_at');
            });
        }

        if (!Schema::hasColumn('table_center_exam_attempt', 'result_email_sent_at')) {
            Schema::table('table_center_exam_attempt', function (Blueprint $table) {
                $table->timestamp('result_email_sent_at')->nullable()->after('result_email_sent');
            });
        }
    }

    /**
     * Drop result email tracking columns.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_exam_attempt')) {
            return;
        }

        Schema::table('table_center_exam_attempt', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_exam_attempt', 'result_email_sent_at')) {
                $table->dropColumn('result_email_sent_at');
            }

            if (Schema::hasColumn('table_center_exam_attempt', 'result_email_sent')) {
                $table->dropColumn('result_email_sent');
            }
        });
    }
};
