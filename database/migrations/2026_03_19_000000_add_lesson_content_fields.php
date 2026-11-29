<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_hocphan_noidung', function (Blueprint $table) {
            $table->integer('thu_tu')->default(0)->after('noidung_chuong')->comment('Thứ tự sắp xếp drag-drop');
            $table->date('ngay_hien_thi')->nullable()->after('thu_tu')->comment('Ngày bắt đầu hiển thị bài học');
            $table->date('han_hoan_thanh')->nullable()->after('ngay_hien_thi')->comment('Hạn hoàn thành bài học');
            $table->string('media_url', 500)->nullable()->after('han_hoan_thanh')->comment('Link video/media ngoài');
            $table->text('mo_ta')->nullable()->after('media_url')->comment('Mô tả chi tiết bài học');
        });
    }

    public function down(): void
    {
        Schema::table('table_hocphan_noidung', function (Blueprint $table) {
            $table->dropColumn(['thu_tu', 'ngay_hien_thi', 'han_hoan_thanh', 'media_url', 'mo_ta']);
        });
    }
};
