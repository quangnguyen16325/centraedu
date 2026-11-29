<?php

use App\Constants\CenterExamPublicationConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Preserve existing round visibility while adding explicit site assignments.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(CenterExamPublicationConstants::TABLE, function (Blueprint $table): void {
            $table->unsignedBigInteger('category_id');
            $table->string('site_code', 16);
            $table->primary(['category_id', 'site_code']);
            $table->index(['site_code', 'category_id']);
            $table->foreign('category_id')->references('id')->on('table_center_category')->cascadeOnDelete();
        });

        $parents = DB::table('table_center_category')
            ->where('loai', 'de_thi')
            ->where('slug', KiemTraCuoiHocPhanConstants::EXAM_ROUND_CATEGORY_SLUG)
            ->pluck('id')->all();

        $visited = array_fill_keys($parents, true);

        while ($parents) {
            $children = DB::table('table_center_category')->where('loai', 'de_thi')
                ->whereIn('parent_id', $parents)->pluck('id')->all();
            $children = array_values(array_filter($children, static fn ($id): bool => !isset($visited[$id])));
            $visited += array_fill_keys($children, true);
            $rows = [];

            foreach ($children as $id) {
                foreach (array_keys(CenterExamPublicationConstants::SITES) as $site) {
                    $rows[] = ['category_id' => $id, 'site_code' => $site];
                }
            }

            foreach (array_chunk($rows, 500) as $batch) {
                DB::table(CenterExamPublicationConstants::TABLE)->insertOrIgnore($batch);
            }

            $parents = $children;
        }
    }

    /**
     * Remove publication assignments without modifying exams or attempts.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(CenterExamPublicationConstants::TABLE);
    }
};
