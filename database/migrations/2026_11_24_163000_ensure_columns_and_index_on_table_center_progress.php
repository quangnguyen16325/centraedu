<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Ensure table_center_progress has program_id, score, completed_at columns and composite index.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_progress')) {
            return;
        }

        Schema::table('table_center_progress', function (Blueprint $table): void {
            if (!Schema::hasColumn('table_center_progress', 'program_id')) {
                $table->unsignedInteger('program_id')->nullable()->after('center_lhp_id');
            }

            if (!Schema::hasColumn('table_center_progress', 'score')) {
                $table->decimal('score', 5, 2)->nullable()->after('completed');
            }

            if (!Schema::hasColumn('table_center_progress', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('score');
            }
        });

        if (
            Schema::hasColumn('table_center_progress', 'masv')
            && Schema::hasColumn('table_center_progress', 'center_lhp_id')
            && Schema::hasColumn('table_center_progress', 'content_type')
            && Schema::hasColumn('table_center_progress', 'content_id')
            && !Schema::hasIndex('table_center_progress', 'idx_history_progress_student_class_content')
        ) {
            Schema::table('table_center_progress', function (Blueprint $table): void {
                $table->index(
                    ['masv', 'center_lhp_id', 'content_type', 'content_id'],
                    'idx_history_progress_student_class_content'
                );
            });
        }
    }

    /**
     * Keep restored production columns and index intact on rollback.
     *
     * @return void
     */
    public function down(): void
    {
        // Intentionally no-op: columns and index belong to active production schema.
    }
};
