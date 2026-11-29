<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_center_lesson_chapters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('title', 255);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('center_lhp_id');
        });

        Schema::table('table_center_lesson_contents', function (Blueprint $table) {
            $table->unsignedBigInteger('chapter_id')->nullable()->after('center_lhp_id');
            $table->index('chapter_id');
        });

        // Seed default chapters for existing lessons — one chapter per class
        $lhpIds = DB::table('table_center_lesson_contents')
            ->distinct()
            ->pluck('center_lhp_id');

        foreach ($lhpIds as $lhpId) {
            $chapterId = DB::table('table_center_lesson_chapters')->insertGetId([
                'center_lhp_id' => $lhpId,
                'title' => 'Nội dung học',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('table_center_lesson_contents')
                ->where('center_lhp_id', $lhpId)
                ->whereNull('chapter_id')
                ->update(['chapter_id' => $chapterId]);
        }
    }

    public function down(): void
    {
        Schema::table('table_center_lesson_contents', function (Blueprint $table) {
            $table->dropIndex(['chapter_id']);
            $table->dropColumn('chapter_id');
        });

        Schema::dropIfExists('table_center_lesson_chapters');
    }
};
