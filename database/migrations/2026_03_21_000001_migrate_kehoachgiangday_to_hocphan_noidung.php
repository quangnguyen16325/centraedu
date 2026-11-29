<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Copy data from table_kehoachgiangday → table_hocphan_noidung
        //    Skip rows that already exist (matching id_hocphan + khungchuongtrinh + buoi + thuochocphan)
        $oldRows = DB::table('table_kehoachgiangday')->get();
        $inserted = 0;
        $skipped = 0;

        foreach ($oldRows as $row) {
            $exists = DB::table('table_hocphan_noidung')
                ->where('id_hocphan', $row->id_hocphan)
                ->where('khungchuongtrinh', $row->khungchuongtrinh)
                ->where('buoi', $row->buoi)
                ->where('thuochocphan', $row->thuochocphan)
                ->exists();

            if ($exists) {
                // Update existing row with ĐCCT fields if they are empty
                DB::table('table_hocphan_noidung')
                    ->where('id_hocphan', $row->id_hocphan)
                    ->where('khungchuongtrinh', $row->khungchuongtrinh)
                    ->where('buoi', $row->buoi)
                    ->where('thuochocphan', $row->thuochocphan)
                    ->update([
                        'hoatdongdayhoc' => DB::raw("COALESCE(hoatdongdayhoc, " . DB::getPdo()->quote($row->hoatdongdayhoc) . ")"),
                        'baidanhgia'     => DB::raw("COALESCE(baidanhgia, " . DB::getPdo()->quote($row->baidanhgia) . ")"),
                        'cdrhocphan'     => DB::raw("COALESCE(cdrhocphan, " . DB::getPdo()->quote($row->cdrhocphan) . ")"),
                    ]);
                $skipped++;
            } else {
                DB::table('table_hocphan_noidung')->insert([
                    'id_hocphan'       => $row->id_hocphan,
                    'buoi'             => $row->buoi,
                    'noidung_chuong'   => $row->noidung,          // noidung → noidung_chuong
                    'hoatdongdayhoc'   => $row->hoatdongdayhoc,
                    'baidanhgia'       => $row->baidanhgia,
                    'cdrhocphan'       => $row->cdrhocphan,
                    'thuochocphan'     => $row->thuochocphan,
                    'khungchuongtrinh' => $row->khungchuongtrinh,
                    'trangthai'        => 1,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
                $inserted++;
            }
        }

        echo "Migration complete: {$inserted} inserted, {$skipped} duplicates updated.\n";

        // 2. Drop the old table
        Schema::dropIfExists('table_kehoachgiangday');
    }

    public function down(): void
    {
        // Recreate table_kehoachgiangday (restore schema only, data not recoverable)
        Schema::create('table_kehoachgiangday', function ($table) {
            $table->integer('id', true);
            $table->integer('buoi')->nullable();
            $table->text('noidung')->nullable();
            $table->text('hoatdongdayhoc')->nullable();
            $table->string('baidanhgia', 255)->nullable();
            $table->string('cdrhocphan', 255)->nullable();
            $table->integer('id_hocphan')->nullable();
            $table->string('thuochocphan', 255)->nullable();
            $table->integer('khungchuongtrinh')->nullable();
        });
    }
};
