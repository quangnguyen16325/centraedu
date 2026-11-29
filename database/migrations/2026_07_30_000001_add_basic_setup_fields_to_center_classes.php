<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add class setup fields.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_lophocphan')) {
            return;
        }

        Schema::table('table_center_lophocphan', function (Blueprint $table): void {
            if (!Schema::hasColumn('table_center_lophocphan', 'doanh_nghiep_id')) {
                $table->unsignedBigInteger('doanh_nghiep_id')->nullable()->after('khoa_hoc_id');
                $table->index('doanh_nghiep_id', 'center_lophocphan_doanh_nghiep_index');
                $table->foreign('doanh_nghiep_id', 'center_lophocphan_doanh_nghiep_foreign')
                    ->references('id')
                    ->on('table_center_doanh_nghiep')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('table_center_lophocphan', 'mo_ta')) {
                $table->text('mo_ta')->nullable()->after('ghi_chu');
            }
        });
    }

    /**
     * Remove class setup fields.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_lophocphan')) {
            return;
        }

        Schema::table('table_center_lophocphan', function (Blueprint $table): void {
            if (Schema::hasColumn('table_center_lophocphan', 'doanh_nghiep_id')) {
                $table->dropForeign('center_lophocphan_doanh_nghiep_foreign');
                $table->dropIndex('center_lophocphan_doanh_nghiep_index');
                $table->dropColumn('doanh_nghiep_id');
            }

            if (Schema::hasColumn('table_center_lophocphan', 'mo_ta')) {
                $table->dropColumn('mo_ta');
            }
        });
    }
};
