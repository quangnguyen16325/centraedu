<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    private const TABLE = 'table_center_exam_attempt';
    private const INDEX = 'center_exam_attempt_pending_grading_idx';

    /**
     * Add the pending grading lookup index.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(self::TABLE) || Schema::hasIndex(self::TABLE, self::INDEX)) {
            return;
        }

        foreach (['grading_status', 'status', 'submitted_at', 'id'] as $column) {
            if (!Schema::hasColumn(self::TABLE, $column)) {
                return;
            }
        }

        Schema::table(self::TABLE, function (Blueprint $table): void {
            $table->index(['grading_status', 'status', 'submitted_at', 'id'], self::INDEX);
        });
    }

    /**
     * Remove the pending grading lookup index.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable(self::TABLE) || !Schema::hasIndex(self::TABLE, self::INDEX)) {
            return;
        }

        Schema::table(self::TABLE, function (Blueprint $table): void {
            $table->dropIndex(self::INDEX);
        });
    }
};
