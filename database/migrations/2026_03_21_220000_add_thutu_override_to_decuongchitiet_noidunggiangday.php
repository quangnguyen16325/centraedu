<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('table_decuongchitiet_noidunggiangday', function (Blueprint $table) {
            $table->integer('thu_tu')->default(0)->after('cdrhocphan')->comment('Thứ tự trong ĐCCT (1,2,3...)');
            $table->text('hoatdongdayhoc')->nullable()->after('thu_tu')->comment('Override hoạt động dạy học');
            $table->string('baidanhgia', 255)->nullable()->after('hoatdongdayhoc')->comment('Override bài đánh giá');
            $table->date('ngay_hien_thi')->nullable()->after('baidanhgia')->comment('Override ngày hiển thị');
            $table->date('han_hoan_thanh')->nullable()->after('ngay_hien_thi')->comment('Override hạn hoàn thành');
            $table->string('media_url', 500)->nullable()->after('han_hoan_thanh')->comment('Override media URL');
            $table->text('mo_ta')->nullable()->after('media_url')->comment('Override mô tả');
            $table->integer('trangthai')->nullable()->after('mo_ta')->comment('Override trạng thái');
        });

        // Populate thu_tu from existing data (use buoi order per khung+hocphan+thuochocphan)
        $groups = DB::table('table_decuongchitiet_noidunggiangday as m')
            ->join('table_hocphan_noidung as n', 'm.hocphan_noidung_id', '=', 'n.id')
            ->select('m.khungchuongtrinh_id', 'm.id_hocphan', 'n.thuochocphan')
            ->distinct()
            ->get();

        foreach ($groups as $g) {
            $rows = DB::table('table_decuongchitiet_noidunggiangday as m')
                ->join('table_hocphan_noidung as n', 'm.hocphan_noidung_id', '=', 'n.id')
                ->where('m.khungchuongtrinh_id', $g->khungchuongtrinh_id)
                ->where('m.id_hocphan', $g->id_hocphan)
                ->where('n.thuochocphan', $g->thuochocphan)
                ->orderBy('n.buoi', 'ASC')
                ->select('m.id')
                ->get();

            $order = 1;
            foreach ($rows as $row) {
                DB::table('table_decuongchitiet_noidunggiangday')
                    ->where('id', $row->id)
                    ->update(['thu_tu' => $order]);
                $order++;
            }
        }
    }

    public function down()
    {
        Schema::table('table_decuongchitiet_noidunggiangday', function (Blueprint $table) {
            $table->dropColumn([
                'thu_tu', 'hoatdongdayhoc', 'baidanhgia',
                'ngay_hien_thi', 'han_hoan_thanh', 'media_url', 'mo_ta', 'trangthai'
            ]);
        });
    }
};
