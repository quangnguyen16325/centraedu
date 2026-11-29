<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add opening dates and the linked exam reference.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_kiemtra_dauvao', function (Blueprint $table): void {
            if (!Schema::hasColumn('table_center_kiemtra_dauvao', 'exam_id')) {
                $table->unsignedBigInteger('exam_id')->nullable()->after('program_id');
            }

            if (!Schema::hasColumn('table_center_kiemtra_dauvao', 'start_at')) {
                $table->dateTime('start_at')->nullable()->after('status');
            }

            if (!Schema::hasColumn('table_center_kiemtra_dauvao', 'end_at')) {
                $table->dateTime('end_at')->nullable()->after('start_at');
            }

            if (!Schema::hasIndex('table_center_kiemtra_dauvao', 'center_entrance_test_exam_id_index')) {
                $table->index('exam_id', 'center_entrance_test_exam_id_index');
            }
        });
    }

    /**
     * Remove opening dates and the linked exam reference.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_kiemtra_dauvao', function (Blueprint $table): void {
            if (Schema::hasIndex('table_center_kiemtra_dauvao', 'center_entrance_test_exam_id_index')) {
                $table->dropIndex('center_entrance_test_exam_id_index');
            }

            $columns = array_values(array_filter(
                ['exam_id', 'start_at', 'end_at'],
                static fn (string $column): bool => Schema::hasColumn('table_center_kiemtra_dauvao', $column)
            ));

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
