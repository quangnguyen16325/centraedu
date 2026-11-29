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
                if (!Schema::hasColumn('table_center_bai_tap', 'quiz_structure_type')) {
                    $table->string('quiz_structure_type', 30)
                        ->nullable()
                        ->after('loai_bai_tap');
                }

                if (!Schema::hasColumn('table_center_bai_tap', 'total_questions')) {
                    $table->unsignedInteger('total_questions')
                        ->default(0)
                        ->after('quiz_structure_type');
                }

                if (!Schema::hasColumn('table_center_bai_tap', 'auto_question_count')) {
                    $table->unsignedInteger('auto_question_count')
                        ->default(0)
                        ->after('total_questions');
                }

                if (!Schema::hasColumn('table_center_bai_tap', 'essay_question_count')) {
                    $table->unsignedInteger('essay_question_count')
                        ->default(0)
                        ->after('auto_question_count');
                }

                if (!Schema::hasColumn('table_center_bai_tap', 'auto_score_max')) {
                    $table->decimal('auto_score_max', 8, 2)
                        ->default(0)
                        ->after('total_score');
                }

                if (!Schema::hasColumn('table_center_bai_tap', 'essay_score_max')) {
                    $table->decimal('essay_score_max', 8, 2)
                        ->default(0)
                        ->after('auto_score_max');
                }
            });
        }

        if (Schema::hasTable('table_center_bai_tap_questions')) {
            Schema::table('table_center_bai_tap_questions', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_bai_tap_questions', 'ref_source')) {
                    $table->string('ref_source', 20)
                        ->default('bank')
                        ->after('bai_tap_id');
                }

                if (!Schema::hasColumn('table_center_bai_tap_questions', 'ref_value')) {
                    $table->string('ref_value', 100)
                        ->nullable()
                        ->after('ref_source');
                }

                if (!Schema::hasColumn('table_center_bai_tap_questions', 'question_key')) {
                    $table->string('question_key', 100)
                        ->nullable()
                        ->after('ref_value');
                }

                if (!Schema::hasColumn('table_center_bai_tap_questions', 'question_type')) {
                    $table->string('question_type', 30)
                        ->nullable()
                        ->after('question_id');
                }

                if (!Schema::hasColumn('table_center_bai_tap_questions', 'score')) {
                    $table->decimal('score', 8, 2)
                        ->default(1)
                        ->after('question_type');
                }

                if (!Schema::hasColumn('table_center_bai_tap_questions', 'auto_gradeable')) {
                    $table->tinyInteger('auto_gradeable')
                        ->default(0)
                        ->after('score');
                }

                if (!Schema::hasColumn('table_center_bai_tap_questions', 'content_snapshot')) {
                    $table->longText('content_snapshot')
                        ->nullable()
                        ->after('auto_gradeable');
                }

                if (!Schema::hasColumn('table_center_bai_tap_questions', 'options_snapshot')) {
                    $table->longText('options_snapshot')
                        ->nullable()
                        ->after('content_snapshot');
                }

                if (!Schema::hasColumn('table_center_bai_tap_questions', 'answer_key_json')) {
                    $table->longText('answer_key_json')
                        ->nullable()
                        ->after('options_snapshot');
                }
            });
        }

        if (!Schema::hasTable('table_center_bai_tap_submission_answers')) {
            Schema::create('table_center_bai_tap_submission_answers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('submission_id');
                $table->unsignedBigInteger('bai_tap_question_id');
                $table->longText('answer_text')->nullable();
                $table->longText('selected_options_json')->nullable();
                $table->tinyInteger('is_correct')->nullable();
                $table->decimal('auto_score', 8, 2)->nullable();
                $table->decimal('manual_score', 8, 2)->nullable();
                $table->decimal('final_score', 8, 2)->nullable();
                $table->text('teacher_comment')->nullable();
                $table->string('graded_by', 100)->nullable();
                $table->timestamp('graded_at')->nullable();
                $table->timestamps();

                $table->foreign('submission_id')
                    ->references('id')
                    ->on('table_center_bai_tap_nop')
                    ->onDelete('cascade');
                $table->foreign('bai_tap_question_id')
                    ->references('id')
                    ->on('table_center_bai_tap_questions')
                    ->onDelete('cascade');
                $table->unique(['submission_id', 'bai_tap_question_id'], 'uq_center_bai_tap_submission_question');
            });
        }

        if (Schema::hasTable('table_center_bai_tap_nop')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_bai_tap_nop', 'submit_status')) {
                    $table->string('submit_status', 30)
                        ->default('submitted')
                        ->after('masv');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'submission_type')) {
                    $table->string('submission_type', 20)
                        ->nullable()
                        ->after('submit_status');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'grader_email')) {
                    $table->string('grader_email', 100)
                        ->nullable()
                        ->after('nhan_xet');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'auto_graded_at')) {
                    $table->timestamp('auto_graded_at')
                        ->nullable()
                        ->after('auto_score');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'manual_graded_at')) {
                    $table->timestamp('manual_graded_at')
                        ->nullable()
                        ->after('manual_score');
                }

                if (!Schema::hasColumn('table_center_bai_tap_nop', 'published_by')) {
                    $table->string('published_by', 100)
                        ->nullable()
                        ->after('result_published_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('table_center_bai_tap_nop')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                foreach ([
                    'submit_status',
                    'submission_type',
                    'grader_email',
                    'auto_graded_at',
                    'manual_graded_at',
                    'published_by',
                ] as $column) {
                    if (Schema::hasColumn('table_center_bai_tap_nop', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        Schema::dropIfExists('table_center_bai_tap_submission_answers');

        if (Schema::hasTable('table_center_bai_tap_questions')) {
            Schema::table('table_center_bai_tap_questions', function (Blueprint $table) {
                foreach ([
                    'ref_source',
                    'ref_value',
                    'question_key',
                    'question_type',
                    'score',
                    'auto_gradeable',
                    'content_snapshot',
                    'options_snapshot',
                    'answer_key_json',
                ] as $column) {
                    if (Schema::hasColumn('table_center_bai_tap_questions', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('table_center_bai_tap')) {
            Schema::table('table_center_bai_tap', function (Blueprint $table) {
                foreach ([
                    'quiz_structure_type',
                    'total_questions',
                    'auto_question_count',
                    'essay_question_count',
                    'auto_score_max',
                    'essay_score_max',
                ] as $column) {
                    if (Schema::hasColumn('table_center_bai_tap', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
