<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('table_center_bai_tap')) {
            Schema::table('table_center_bai_tap', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_bai_tap', 'result_publish_mode')) {
                    $table->string('result_publish_mode', 30)
                        ->default('immediate')
                        ->after('rubric');
                }

                if (!Schema::hasColumn('table_center_bai_tap', 'show_partial_auto_score')) {
                    $table->tinyInteger('show_partial_auto_score')
                        ->default(1)
                        ->after('result_publish_mode');
                }

                if (!Schema::hasColumn('table_center_bai_tap', 'total_score')) {
                    $table->decimal('total_score', 8, 2)
                        ->default(0)
                        ->after('show_partial_auto_score');
                }
            });
        }

        if (Schema::hasTable('table_center_bai_tap_nop')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_bai_tap_nop', 'auto_score')) {
                    $table->decimal('auto_score', 8, 2)
                        ->nullable()
                        ->after('diem');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'manual_score')) {
                    $table->decimal('manual_score', 8, 2)
                        ->nullable()
                        ->after('auto_score');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'final_score')) {
                    $table->decimal('final_score', 8, 2)
                        ->nullable()
                        ->after('manual_score');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'max_score')) {
                    $table->decimal('max_score', 8, 2)
                        ->nullable()
                        ->after('final_score');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'auto_grades')) {
                    $table->json('auto_grades')
                        ->nullable()
                        ->after('max_score');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'manual_grades')) {
                    $table->json('manual_grades')
                        ->nullable()
                        ->after('auto_grades');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'grading_status')) {
                    $table->string('grading_status', 30)
                        ->nullable()
                        ->after('manual_grades');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'is_result_published')) {
                    $table->tinyInteger('is_result_published')
                        ->default(0)
                        ->after('grading_status');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'published_scope')) {
                    $table->string('published_scope', 20)
                        ->nullable()
                        ->after('is_result_published');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'result_published_at')) {
                    $table->timestamp('result_published_at')
                        ->nullable()
                        ->after('published_scope');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('table_center_bai_tap_nop')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                foreach ([
                    'auto_score',
                    'manual_score',
                    'final_score',
                    'max_score',
                    'auto_grades',
                    'manual_grades',
                    'grading_status',
                    'is_result_published',
                    'published_scope',
                    'result_published_at',
                ] as $column) {
                    if (Schema::hasColumn('table_center_bai_tap_nop', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('table_center_bai_tap')) {
            Schema::table('table_center_bai_tap', function (Blueprint $table) {
                foreach ([
                    'result_publish_mode',
                    'show_partial_auto_score',
                    'total_score',
                ] as $column) {
                    if (Schema::hasColumn('table_center_bai_tap', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
