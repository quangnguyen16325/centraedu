<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_de_thi', function (Blueprint $table) {
            $table->enum('visibility', ['private', 'public'])->default('private')->after('id');
            $table->boolean('shuffle')->default(false)->after('loai');
            $table->integer('so_lan_thi_toi_da')->default(1)->after('thoi_gian_phut');
            $table->decimal('diem_sai', 5, 2)->default(0)->after('diem_toi_da');
            $table->decimal('diem_dung', 5, 2)->default(1)->after('diem_sai');
            $table->integer('phan_bo_de')->default(0)->after('diem_dung');
            $table->integer('phan_bo_tb')->default(0)->after('phan_bo_de');
            $table->integer('phan_bo_kho')->default(0)->after('phan_bo_tb');
            $table->enum('nguon_cau_hoi', ['auto', 'manual'])->default('manual')->after('phan_bo_kho');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_de_thi', function (Blueprint $table) {
            $table->dropColumn([
                'visibility', 'shuffle', 'so_lan_thi_toi_da',
                'diem_sai', 'diem_dung',
                'phan_bo_de', 'phan_bo_tb', 'phan_bo_kho',
                'nguon_cau_hoi',
            ]);
        });
    }
};
