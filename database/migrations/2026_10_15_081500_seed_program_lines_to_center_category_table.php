<?php

use App\Constants\CenterClassTypeConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('table_center_category')) {
            return;
        }

        $now = now();
        $defaults = [
            [
                'ten' => 'Kaiwa',
                'slug' => CenterClassTypeConstants::PROGRAM_LINE_KAIWA,
                'loai' => CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE,
                'thu_tu' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ten' => 'JLPT',
                'slug' => CenterClassTypeConstants::PROGRAM_LINE_JLPT,
                'loai' => CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE,
                'thu_tu' => 2,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($defaults as $item) {
            $exists = DB::table('table_center_category')
                ->where('loai', CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE)
                ->where('slug', $item['slug'])
                ->exists();

            if (!$exists) {
                DB::table('table_center_category')->insert($item);
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('table_center_category')) {
            return;
        }

        DB::table('table_center_category')
            ->where('loai', CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE)
            ->whereIn('slug', [
                CenterClassTypeConstants::PROGRAM_LINE_KAIWA,
                CenterClassTypeConstants::PROGRAM_LINE_JLPT,
            ])
            ->delete();
    }
};
