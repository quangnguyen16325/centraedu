<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_kiemtra_dauvao')) {
            Schema::create('table_center_kiemtra_dauvao', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('program_id')->nullable();
                $table->unsignedBigInteger('exam_id')->nullable()->index();
                $table->string('title', 255);
                $table->text('description')->nullable();
                $table->string('image', 500)->nullable();
                $table->string('token', 64)->nullable()->unique();
                $table->string('slug', 100)->nullable()->index();
                $table->string('status', 20)->default('public')->index();
                $table->boolean('is_public')->default(true);
                $table->integer('duration_minutes')->default(60);
                $table->decimal('pass_score', 5, 2)->default(50);
                $table->dateTime('start_at')->nullable()->index();
                $table->dateTime('end_at')->nullable()->index();
                $table->timestamps();
            });
        } else {
            Schema::table('table_center_kiemtra_dauvao', function (Blueprint $table): void {
                if (!Schema::hasColumn('table_center_kiemtra_dauvao', 'token')) {
                    $table->string('token', 64)->nullable()->unique()->after('image');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao', 'slug')) {
                    $table->string('slug', 100)->nullable()->index()->after('token');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao', 'is_public')) {
                    $table->boolean('is_public')->default(true)->after('status');
                }
            });

            // Backfill tokens for existing records without tokens
            $existing = DB::table('table_center_kiemtra_dauvao')
                ->whereNull('token')
                ->orWhere('token', '')
                ->get(['id', 'title']);

            foreach ($existing as $item) {
                DB::table('table_center_kiemtra_dauvao')
                    ->where('id', $item->id)
                    ->update([
                        'token' => Str::random(32),
                        'slug' => Str::slug($item->title) . '-' . Str::random(6),
                    ]);
            }
        }

        if (!Schema::hasTable('table_center_kiemtra_dauvao_attempt')) {
            Schema::create('table_center_kiemtra_dauvao_attempt', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('test_id')->index();
                $table->unsignedBigInteger('exam_id')->nullable()->index();
                $table->unsignedBigInteger('exam_attempt_id')->nullable()->index();
                $table->string('masv', 50)->nullable()->index();
                $table->string('ho_ten', 255)->nullable();
                $table->string('email', 255)->nullable()->index();
                $table->string('phone', 30)->nullable();
                $table->boolean('is_student')->default(false)->index();
                $table->decimal('score', 5, 2)->nullable();
                $table->decimal('max_score', 5, 2)->nullable();
                $table->unsignedInteger('correct_count')->default(0);
                $table->unsignedInteger('total_questions')->default(0);
                $table->boolean('is_passed')->nullable()->index();
                $table->string('status', 30)->default('in_progress')->index();
                $table->longText('answers_json')->nullable();
                $table->string('guest_access_token', 64)->nullable()->index();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('submitted_at')->nullable()->index();
                $table->timestamp('finished_at')->nullable();
                $table->timestamps();

                $table->index(['test_id', 'email']);
                $table->index(['test_id', 'masv']);
            });
        } else {
            Schema::table('table_center_kiemtra_dauvao_attempt', function (Blueprint $table): void {
                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'exam_id')) {
                    $table->unsignedBigInteger('exam_id')->nullable()->index()->after('test_id');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'exam_attempt_id')) {
                    $table->unsignedBigInteger('exam_attempt_id')->nullable()->index()->after('exam_id');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'ho_ten')) {
                    $table->string('ho_ten', 255)->nullable()->after('masv');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'email')) {
                    $table->string('email', 255)->nullable()->index()->after('ho_ten');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'phone')) {
                    $table->string('phone', 30)->nullable()->after('email');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'is_student')) {
                    $table->boolean('is_student')->default(false)->index()->after('phone');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'max_score')) {
                    $table->decimal('max_score', 5, 2)->nullable()->after('score');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'correct_count')) {
                    $table->unsignedInteger('correct_count')->default(0)->after('max_score');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'total_questions')) {
                    $table->unsignedInteger('total_questions')->default(0)->after('correct_count');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'is_passed')) {
                    $table->boolean('is_passed')->nullable()->index()->after('total_questions');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'status')) {
                    $table->string('status', 30)->default('in_progress')->index()->after('is_passed');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'guest_access_token')) {
                    $table->string('guest_access_token', 64)->nullable()->index()->after('answers_json');
                }

                if (!Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'submitted_at')) {
                    $table->timestamp('submitted_at')->nullable()->index()->after('started_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_kiemtra_dauvao_attempt')) {
            Schema::table('table_center_kiemtra_dauvao_attempt', function (Blueprint $table): void {
                $columns = [
                    'exam_id',
                    'exam_attempt_id',
                    'ho_ten',
                    'email',
                    'phone',
                    'is_student',
                    'max_score',
                    'correct_count',
                    'total_questions',
                    'is_passed',
                    'status',
                    'guest_access_token',
                    'submitted_at',
                ];

                foreach ($columns as $column) {
                    if (Schema::hasColumn('table_center_kiemtra_dauvao_attempt', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('table_center_kiemtra_dauvao')) {
            Schema::table('table_center_kiemtra_dauvao', function (Blueprint $table): void {
                $columns = ['token', 'slug', 'is_public'];

                foreach ($columns as $column) {
                    if (Schema::hasColumn('table_center_kiemtra_dauvao', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
