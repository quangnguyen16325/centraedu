<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Migrate data from old table → new table
        if (Schema::hasTable('table_center_buoihoc_diemdanh') && Schema::hasTable('table_center_diemdanh')) {
            $oldRecords = DB::table('table_center_buoihoc_diemdanh as dd')
                ->join('table_center_buoihoc as bh', 'bh.id', '=', 'dd.buoihoc_id')
                ->select(
                    'dd.masv',
                    'bh.center_lhp_id',
                    'bh.ngay_hoc as ngay',
                    'dd.co_mat',
                    'dd.ghi_chu',
                    'dd.created_at',
                    'dd.updated_at'
                )
                ->get();

            $inserted = 0;
            foreach ($oldRecords as $r) {
                // Skip if already exists in new table
                $exists = DB::table('table_center_diemdanh')
                    ->where('masv', $r->masv)
                    ->where('center_lhp_id', $r->center_lhp_id)
                    ->where('ngay', $r->ngay)
                    ->exists();

                if (!$exists && $r->ngay) {
                    DB::table('table_center_diemdanh')->insert([
                        'masv' => $r->masv,
                        'center_lhp_id' => $r->center_lhp_id,
                        'ngay' => $r->ngay,
                        'trang_thai' => $r->co_mat ? 'present' : 'absent',
                        'ghi_chu' => $r->ghi_chu,
                        'created_at' => $r->created_at,
                        'updated_at' => $r->updated_at,
                    ]);
                    $inserted++;
                }
            }

            echo "  Migrated {$inserted} attendance records from old → new table\n";
        }

        // 2. Drop old table
        Schema::dropIfExists('table_center_buoihoc_diemdanh');
    }

    public function down(): void
    {
        // Recreate old table structure (no data restore)
        if (!Schema::hasTable('table_center_buoihoc_diemdanh')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement("CREATE TABLE table_center_buoihoc_diemdanh (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    buoihoc_id INT UNSIGNED NOT NULL,
                    masv VARCHAR(20) NOT NULL,
                    co_mat TINYINT DEFAULT 1,
                    ghi_chu VARCHAR(255) NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
        }
    }
};
