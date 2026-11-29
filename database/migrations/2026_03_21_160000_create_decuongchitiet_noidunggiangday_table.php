<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateDecuongchitietNoidunggiangdayTable extends Migration
{
    public function up()
    {
        // 1. Create the new mapping table
        Schema::create('table_decuongchitiet_noidunggiangday', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('hocphan_noidung_id')->index()->comment('FK → table_hocphan_noidung.id');
            $table->unsignedInteger('khungchuongtrinh_id')->index()->comment('FK → table_khungchuongtrinh.id');
            $table->unsignedInteger('id_hocphan')->index()->comment('FK → table_hocphan.id');
            $table->string('cdrhocphan', 255)->nullable()->comment('Chuẩn đầu ra học phần cho ĐCCT');
            $table->timestamps();
        });

        // 2. Migrate existing ĐCCT rows from table_hocphan_noidung → new table
        $dcctRows = DB::table('table_hocphan_noidung')
            ->whereNotNull('khungchuongtrinh')
            ->where('khungchuongtrinh', '!=', '')
            ->where('khungchuongtrinh', '!=', '0')
            ->get();

        foreach ($dcctRows as $row) {
            DB::table('table_decuongchitiet_noidunggiangday')->insert([
                'hocphan_noidung_id' => $row->id,
                'khungchuongtrinh_id' => $row->khungchuongtrinh,
                'id_hocphan' => $row->id_hocphan,
                'cdrhocphan' => $row->cdrhocphan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 3. Drop the khungchuongtrinh column from table_hocphan_noidung
        Schema::table('table_hocphan_noidung', function (Blueprint $table) {
            $table->dropColumn('khungchuongtrinh');
        });
    }

    public function down()
    {
        // Restore khungchuongtrinh column
        Schema::table('table_hocphan_noidung', function (Blueprint $table) {
            $table->integer('khungchuongtrinh')->nullable()->after('thuochocphan');
        });

        // Copy data back
        $mappings = DB::table('table_decuongchitiet_noidunggiangday')->get();
        foreach ($mappings as $mapping) {
            DB::table('table_hocphan_noidung')
                ->where('id', $mapping->hocphan_noidung_id)
                ->update(['khungchuongtrinh' => $mapping->khungchuongtrinh_id]);
        }

        Schema::dropIfExists('table_decuongchitiet_noidunggiangday');
    }
}
