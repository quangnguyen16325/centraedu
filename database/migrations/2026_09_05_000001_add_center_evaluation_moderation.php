<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add evaluation moderation state and audit history.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_danh_gia', function (Blueprint $table): void {
            $table->string('moderation_status', 20)->default('published')->index();
            $table->string('submission_key', 64)->nullable()->unique();
            $table->foreignId('online_session_id')->nullable()->constrained('table_center_online_session')->nullOnDelete();
            $table->index(['lich_day_id', 'nguoi_danh_gia', 'email_or_masv'], 'center_evaluation_student_session');
            $table->index(['online_session_id', 'nguoi_danh_gia', 'email_or_masv'], 'center_evaluation_student_online_session');
        });

        Schema::create('table_center_evaluation_moderation_logs', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('evaluation_id')->index();
            $table->string('actor', 100);
            $table->string('previous_status', 20);
            $table->string('status', 20);
            $table->string('reason', 1000);
            $table->timestamp('created_at');
        });
    }

    /**
     * Remove evaluation moderation schema.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_evaluation_moderation_logs');
        Schema::table('table_center_danh_gia', function (Blueprint $table): void {
            $table->dropIndex('center_evaluation_student_session');
            $table->dropForeign(['online_session_id']);
            $table->dropIndex('center_evaluation_student_online_session');
            $table->dropColumn('online_session_id');
            $table->dropUnique(['submission_key']);
            $table->dropColumn('submission_key');
            $table->dropIndex(['moderation_status']);
            $table->dropColumn('moderation_status');
        });
    }
};
