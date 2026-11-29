<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $settings = [
            ['key' => 'homepage.banner_title', 'value' => 'VỮNG TIẾNG NHẬT - VỮNG TƯƠNG LAI', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'homepage.banner_description', 'value' => 'Dành cho người đi làm tại Nhật', 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($settings as $s) {
            DB::table('table_settings')->updateOrInsert(
                ['key' => $s['key']],
                $s
            );
        }
    }

    public function down(): void
    {
        DB::table('table_settings')->whereIn('key', [
            'homepage.banner_title',
            'homepage.banner_description',
        ])->delete();
    }
};
