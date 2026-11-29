<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_category')) {
            return;
        }

        $categories = DB::table('table_center_category')->orderBy('id', 'asc')->get();
        $seen = [];

        foreach ($categories as $category) {
            $loai = (string) ($category->loai ?? 'general');
            $baseSlug = Str::slug((string) ($category->slug ?: $category->ten));

            if (empty($baseSlug)) {
                $baseSlug = 'danh-muc';
            }

            $key = $loai . ':' . $baseSlug;

            if (!isset($seen[$key])) {
                $seen[$key] = 1;
                $finalSlug = $baseSlug;
            } else {
                $count = $seen[$key]++;
                $finalSlug = $baseSlug . '-' . $count;

                while (
                    DB::table('table_center_category')
                        ->where('slug', $finalSlug)
                        ->where('loai', $loai)
                        ->where('id', '!=', $category->id)
                        ->exists()
                ) {
                    $count = $seen[$key]++;
                    $finalSlug = $baseSlug . '-' . $count;
                }
            }

            DB::table('table_center_category')
                ->where('id', $category->id)
                ->update(['slug' => $finalSlug]);
        }
    }

    public function down(): void
    {
    }
};
