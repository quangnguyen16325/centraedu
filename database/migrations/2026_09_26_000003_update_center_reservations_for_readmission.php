<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add reservation details and the destination class for re-admission.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_baoluu')) {
            return;
        }

        $integerColumns = [
            'so_buoi_da_dien_ra',
            'so_buoi_da_hoc',
            'so_buoi_ke_hoach_bao_luu',
            'so_buoi_bao_luu_thuc_te',
            'so_buoi_con_lai_cua_khoa',
        ];

        $missingIntegerColumns = array_values(array_filter(
            $integerColumns,
            static fn (string $column): bool => !Schema::hasColumn('table_center_baoluu', $column)
        ));
        $missingEvidence = !Schema::hasColumn('table_center_baoluu', 'file_minh_chung');
        $missingEndDate = !Schema::hasColumn('table_center_baoluu', 'ngay_ket_thuc_thuc_te');
        $missingAssignedClass = !Schema::hasColumn('table_center_baoluu', 'new_center_lhp_id');

        if ($missingEvidence || $missingEndDate || $missingAssignedClass || [] !== $missingIntegerColumns) {
            Schema::table('table_center_baoluu', function (Blueprint $table) use ($missingEvidence, $missingEndDate, $missingAssignedClass, $missingIntegerColumns): void {
                if ($missingEvidence) {
                    $table->string('file_minh_chung')->nullable();
                }

                foreach ($missingIntegerColumns as $column) {
                    $table->unsignedInteger($column)->default(0);
                }

                if ($missingEndDate) {
                    $table->dateTime('ngay_ket_thuc_thuc_te')->nullable();
                }

                if ($missingAssignedClass) {
                    $table->unsignedBigInteger('new_center_lhp_id')->nullable()->index();
                }
            });
        }

        Schema::table('table_center_baoluu', function (Blueprint $table): void {
            $table->string('trang_thai', 20)->default('pending')->change();
        });
    }

    /**
     * Restore reservation statuses when no re-admission has been completed.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_baoluu')) {
            return;
        }

        if (DB::table('table_center_baoluu')->where('trang_thai', 'completed')->exists()) {
            throw new RuntimeException('Cannot restore reservation statuses while completed records exist.');
        }

        Schema::table('table_center_baoluu', function (Blueprint $table): void {
            $table->enum('trang_thai', ['pending', 'approved', 'rejected'])->default('pending')->change();
        });
    }
};
