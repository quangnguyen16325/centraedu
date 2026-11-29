<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Enhance khoa_hoc for Udemy-style frontend ───
        if (!Schema::hasColumn('table_center_khoa_hoc', 'thumbnail')) {
            Schema::table('table_center_khoa_hoc', function (Blueprint $table) {
                $table->string('thumbnail', 500)->nullable()->after('mo_ta');
                $table->string('video_intro', 500)->nullable()->after('thumbnail');
                $table->text('what_learn')->nullable()->after('video_intro');         // JSON or newline-separated
                $table->text('requirements')->nullable()->after('what_learn');         // JSON or newline-separated
                $table->text('target_audience')->nullable()->after('requirements');    // JSON or newline-separated
                $table->enum('level', ['beginner', 'intermediate', 'advanced', 'all'])->default('all')->after('target_audience');
                $table->string('language', 50)->default('Tiếng Việt')->after('level');
                $table->string('instructor_name', 100)->nullable()->after('language');
                $table->string('instructor_avatar', 500)->nullable()->after('instructor_name');
                $table->text('instructor_bio')->nullable()->after('instructor_avatar');
                $table->decimal('rating', 3, 2)->default(0)->after('instructor_bio');
                $table->unsignedInteger('enrolled_count')->default(0)->after('rating');
            });
        }

        // ─── Course Sections (chương / phần) ───
        Schema::create('table_center_khoa_hoc_section', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('khoa_hoc_id');
            $table->string('ten', 255);
            $table->text('mo_ta')->nullable();
            $table->integer('thu_tu')->default(0);
            $table->timestamps();

            $table->foreign('khoa_hoc_id')->references('id')->on('table_center_khoa_hoc')->cascadeOnDelete();
        });

        // ─── Section Lectures / Items (bài giảng trong phần) ───
        Schema::create('table_center_khoa_hoc_lecture', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('section_id');
            $table->string('ten', 255);
            $table->text('mo_ta')->nullable();
            $table->enum('loai', ['video', 'article', 'quiz', 'assignment', 'resource'])->default('video');
            $table->string('url', 500)->nullable();              // video URL or embed
            $table->string('file_path', 500)->nullable();
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->boolean('is_preview')->default(false);       // free preview
            $table->integer('thu_tu')->default(0);
            $table->timestamps();

            $table->foreign('section_id')->references('id')->on('table_center_khoa_hoc_section')->cascadeOnDelete();
        });

        // ─── Add category_id filter to question bank random generation ───
        // Already exists in schema: table_center_question_bank.category_id
        // But add chapter field for finer grouping
        if (!Schema::hasColumn('table_center_question_bank', 'chuong')) {
            Schema::table('table_center_question_bank', function (Blueprint $table) {
                $table->string('chuong', 100)->nullable()->after('category_id');  // chapter label
                $table->string('tag', 255)->nullable()->after('chuong');          // tags for filtering
            });
        }

        // ─── Seed demo khoa_hoc data for Udemy-style ───
        $existingCourse = DB::table('table_center_khoa_hoc')->first();
        if ($existingCourse) {
            DB::table('table_center_khoa_hoc')->where('id', $existingCourse->id)->update([
                'thumbnail' => '/images/course-default.jpg',
                'what_learn' => json_encode([
                    'Nắm vững kiến thức nền tảng về lập trình',
                    'Thực hành với các bài tập thực tế',
                    'Hiểu rõ quy trình phát triển phần mềm',
                    'Tự tin xây dựng ứng dụng đầu tiên',
                ]),
                'requirements' => json_encode([
                    'Có máy tính cài đặt môi trường lập trình',
                    'Kiến thức toán học cơ bản',
                    'Không cần kinh nghiệm trước đó',
                ]),
                'target_audience' => json_encode([
                    'Sinh viên CNTT năm nhất và năm hai',
                    'Người mới bắt đầu học lập trình',
                    'Ai muốn chuyển đổi nghề nghiệp sang IT',
                ]),
                'level' => 'beginner',
                'language' => 'Tiếng Việt',
                'instructor_name' => 'Trung tâm Đào tạo PTIT',
                'instructor_bio' => 'Trung tâm đào tạo thuộc Học viện Công nghệ Bưu chính Viễn thông, chuyên đào tạo các khóa học CNTT chất lượng cao.',
                'rating' => 4.8,
                'enrolled_count' => 156,
                'updated_at' => now(),
            ]);

            // Create sections & lectures
            $s1 = DB::table('table_center_khoa_hoc_section')->insertGetId([
                'khoa_hoc_id' => $existingCourse->id,
                'ten' => 'Giới thiệu khóa học',
                'thu_tu' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('table_center_khoa_hoc_lecture')->insert([
                ['section_id' => $s1, 'ten' => 'Chào mừng đến khóa học', 'loai' => 'video', 'duration_minutes' => 5, 'is_preview' => true, 'thu_tu' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['section_id' => $s1, 'ten' => 'Hướng dẫn sử dụng nền tảng', 'loai' => 'article', 'duration_minutes' => 3, 'is_preview' => true, 'thu_tu' => 2, 'created_at' => now(), 'updated_at' => now()],
            ]);

            $s2 = DB::table('table_center_khoa_hoc_section')->insertGetId([
                'khoa_hoc_id' => $existingCourse->id,
                'ten' => 'Kiến thức cơ bản',
                'thu_tu' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('table_center_khoa_hoc_lecture')->insert([
                ['section_id' => $s2, 'ten' => 'Biến và kiểu dữ liệu', 'loai' => 'video', 'duration_minutes' => 12, 'is_preview' => false, 'thu_tu' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['section_id' => $s2, 'ten' => 'Toán tử và biểu thức', 'loai' => 'video', 'duration_minutes' => 15, 'is_preview' => false, 'thu_tu' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['section_id' => $s2, 'ten' => 'Cấu trúc điều khiển', 'loai' => 'video', 'duration_minutes' => 20, 'is_preview' => false, 'thu_tu' => 3, 'created_at' => now(), 'updated_at' => now()],
                ['section_id' => $s2, 'ten' => 'Bài tập thực hành', 'loai' => 'assignment', 'duration_minutes' => 30, 'is_preview' => false, 'thu_tu' => 4, 'created_at' => now(), 'updated_at' => now()],
                ['section_id' => $s2, 'ten' => 'Quiz kiểm tra', 'loai' => 'quiz', 'duration_minutes' => 10, 'is_preview' => false, 'thu_tu' => 5, 'created_at' => now(), 'updated_at' => now()],
            ]);

            $s3 = DB::table('table_center_khoa_hoc_section')->insertGetId([
                'khoa_hoc_id' => $existingCourse->id,
                'ten' => 'Nâng cao và ứng dụng',
                'thu_tu' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('table_center_khoa_hoc_lecture')->insert([
                ['section_id' => $s3, 'ten' => 'Hàm và thủ tục', 'loai' => 'video', 'duration_minutes' => 18, 'is_preview' => false, 'thu_tu' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['section_id' => $s3, 'ten' => 'Mảng và chuỗi', 'loai' => 'video', 'duration_minutes' => 22, 'is_preview' => false, 'thu_tu' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['section_id' => $s3, 'ten' => 'Dự án cuối khóa', 'loai' => 'assignment', 'duration_minutes' => 60, 'is_preview' => false, 'thu_tu' => 3, 'created_at' => now(), 'updated_at' => now()],
                ['section_id' => $s3, 'ten' => 'Thi cuối khóa', 'loai' => 'quiz', 'duration_minutes' => 30, 'is_preview' => false, 'thu_tu' => 4, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_khoa_hoc_lecture');
        Schema::dropIfExists('table_center_khoa_hoc_section');

        if (Schema::hasColumn('table_center_question_bank', 'chuong')) {
            Schema::table('table_center_question_bank', function (Blueprint $table) {
                $table->dropColumn(['chuong', 'tag']);
            });
        }

        if (Schema::hasColumn('table_center_khoa_hoc', 'thumbnail')) {
            Schema::table('table_center_khoa_hoc', function (Blueprint $table) {
                $table->dropColumn([
                    'thumbnail', 'video_intro', 'what_learn', 'requirements', 'target_audience',
                    'level', 'language', 'instructor_name', 'instructor_avatar', 'instructor_bio',
                    'rating', 'enrolled_count'
                ]);
            });
        }
    }
};
