<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Thêm index để tăng tốc query thongkeHPTrucTrac2:
     *
     * SELECT a.masv, a.hocphan_id, ...
     * FROM table_svlophocphan AS a
     * JOIN table_lophocphan AS b ON a.idlop = b.id
     * WHERE a.trangthai = 0 AND b.lhp_id IS NULL AND a.namhoc = ? AND a.hocky = ?
     * AND NOT EXISTS (
     *     SELECT 1 FROM table_hocphi WHERE masv=a.masv AND hocphan_id=a.hocphan_id
     *                                  AND namhoc=? AND hocky=?
     * )
     */
    public function up(): void
    {
        // Index 1: table_svlophocphan - filter chính (namhoc, hocky, trangthai) + JOIN column (idlop)
        // Giúp WHERE a.namhoc=? AND a.hocky=? AND a.trangthai=0 không cần full table scan
        $this->addIndexIfNotExists('table_svlophocphan', 'idx_svlhp_namhoc_hocky_trangthai', ['namhoc', 'hocky', 'trangthai']);

        // Index 2: table_hocphi - NOT EXISTS subquery lookup (masv, hocphan_id, namhoc, hocky)
        // Mỗi row từ svlophocphan sẽ lookup table_hocphi → cần covering index
        $this->addIndexIfNotExists('table_hocphi', 'idx_hocphi_masv_hocphan_namhoc_hocky', ['masv', 'hocphan_id', 'namhoc', 'hocky']);

        // Index 3: table_lophocphan - filter b.lhp_id IS NULL trong JOIN
        // Giúp MySQL dùng index để filter lhp_id IS NULL sau JOIN
        $this->addIndexIfNotExists('table_lophocphan', 'idx_lhp_lhpid', ['lhp_id']);
    }

    public function down(): void
    {
        $this->dropIndexIfExists('table_svlophocphan', 'idx_svlhp_namhoc_hocky_trangthai');
        $this->dropIndexIfExists('table_hocphi', 'idx_hocphi_masv_hocphan_namhoc_hocky');
        $this->dropIndexIfExists('table_lophocphan', 'idx_lhp_lhpid');
    }

    private function addIndexIfNotExists(string $table, string $indexName, array $columns): void
    {
        // Kiểm tra xem index đã tồn tại chưa trước khi tạo
        $exists = DB::select("
            SELECT COUNT(*) as cnt
            FROM information_schema.statistics
            WHERE table_schema = DATABASE()
              AND table_name = ?
              AND index_name = ?
        ", [$table, $indexName]);

        if ($exists[0]->cnt == 0) {
            Schema::table($table, function (Blueprint $table) use ($indexName, $columns) {
                $table->index($columns, $indexName);
            });
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        $exists = DB::select("
            SELECT COUNT(*) as cnt
            FROM information_schema.statistics
            WHERE table_schema = DATABASE()
              AND table_name = ?
              AND index_name = ?
        ", [$table, $indexName]);

        if ($exists[0]->cnt > 0) {
            Schema::table($table, function (Blueprint $table) use ($indexName) {
                $table->dropIndex($indexName);
            });
        }
    }
};
