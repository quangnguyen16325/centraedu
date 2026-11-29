<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Repair automatically approved requests saved with an empty status.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('table_center_don_nghi')
            ->where('trang_thai', '')
            ->where('duyet_boi', 'Hệ thống')
            ->where('ghi_chu_duyet', 'Tự động duyệt do học viên còn số buổi nghỉ cho phép.')
            ->update([
                'trang_thai' => 'dong_y',
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migration.
     *
     * @return void
     */
    public function down(): void
    {
    }
};
