<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add hocphan_noidung_id to lophocphan_noidung (GV taught content mapping)
        Schema::table('table_lophocphan_noidung', function (Blueprint $table) {
            $table->integer('hocphan_noidung_id')->nullable()->after('noidung')
                ->comment('FK to table_hocphan_noidung.id - links taught content to syllabus');
        });

        // Create SV lesson completion tracking table
        Schema::create('table_sv_baihoc_hoanthanh', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('masv', 20)->index();
            $table->integer('hocphan_noidung_id')->index()->comment('FK to table_hocphan_noidung.id');
            $table->tinyInteger('trang_thai')->default(0)->comment('0=chua hoc, 1=dang hoc, 2=hoan thanh');
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['masv', 'hocphan_noidung_id']);
        });
    }

    public function down(): void
    {
        Schema::table('table_lophocphan_noidung', function (Blueprint $table) {
            $table->dropColumn('hocphan_noidung_id');
        });
        Schema::dropIfExists('table_sv_baihoc_hoanthanh');
    }
};
