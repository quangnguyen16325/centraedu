<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableHocphiDongiaLinhvucAndAddColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Create table_hocphi_dongia_linhvuc
        if (!Schema::hasTable('table_hocphi_dongia_linhvuc')) {
            Schema::create('table_hocphi_dongia_linhvuc', function (Blueprint $table) {
                $table->increments('id');
                $table->string('ten_linhvuc');
                $table->text('mota')->nullable();
                $table->timestamps();
            });

            // Seed data
            DB::table('table_hocphi_dongia_linhvuc')->insert([
                ['id' => 1, 'ten_linhvuc' => 'Khối ngành III (Kinh doanh và quản lý)', 'mota' => ''],
                ['id' => 2, 'ten_linhvuc' => 'Khối ngành V (Máy tính và CN thông tin, công nghệ kỹ thuật, kỹ thuật)', 'mota' => ''],
                ['id' => 3, 'ten_linhvuc' => 'Khối ngành VII (Thông tin)', 'mota' => ''],
            ]);
        }

        // 2. Add linhvuc column to table_nganh if not exists
        if (Schema::hasTable('table_nganh') && !Schema::hasColumn('table_nganh', 'linhvuc')) {
            Schema::table('table_nganh', function (Blueprint $table) {
                $table->integer('linhvuc')->nullable()->after('tennganh'); // Adjust 'after' as needed
            });

            // Update existing majors based on keywords
            DB::table('table_nganh')->where('tennganh', 'like', '%Kinh doanh%')->update(['linhvuc' => 1]);
            DB::table('table_nganh')->where('tennganh', 'like', '%Quản trị%')->update(['linhvuc' => 1]);

            DB::table('table_nganh')->where('tennganh', 'like', '%Công nghệ%')->update(['linhvuc' => 2]);
            DB::table('table_nganh')->where('tennganh', 'like', '%Máy tính%')->update(['linhvuc' => 2]);
            DB::table('table_nganh')->where('tennganh', 'like', '%Kỹ thuật%')->update(['linhvuc' => 2]);

            DB::table('table_nganh')->where('tennganh', 'like', '%Thông tin%')->where('linhvuc', null)->update(['linhvuc' => 3]);

            // Default remaining to 2 (IT/Engineering usually dominant in this context if unknown)
            DB::table('table_nganh')->whereNull('linhvuc')->update(['linhvuc' => 2]);
        }

        // 3. Add linhvuc column to table_hocphi_dongia if not exists
        if (Schema::hasTable('table_hocphi_dongia') && !Schema::hasColumn('table_hocphi_dongia', 'linhvuc')) {
            Schema::table('table_hocphi_dongia', function (Blueprint $table) {
                $table->integer('linhvuc')->nullable()->after('nganh_id');
            });

            // Update data from table_nganh
            // We need to join update. Laravel Query Builder join update syntax:
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement('UPDATE table_hocphi_dongia JOIN table_nganh ON table_hocphi_dongia.nganh_id = table_nganh.id SET table_hocphi_dongia.linhvuc = table_nganh.linhvuc');
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('table_hocphi_dongia') && Schema::hasColumn('table_hocphi_dongia', 'linhvuc')) {
            Schema::table('table_hocphi_dongia', function (Blueprint $table) {
                $table->dropColumn('linhvuc');
            });
        }

        if (Schema::hasTable('table_nganh') && Schema::hasColumn('table_nganh', 'linhvuc')) {
            Schema::table('table_nganh', function (Blueprint $table) {
                $table->dropColumn('linhvuc');
            });
        }

        Schema::dropIfExists('table_hocphi_dongia_linhvuc');
    }
}
