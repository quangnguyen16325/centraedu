<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_options_hocphi')) {
            Schema::create('table_options_hocphi', function (Blueprint $table) {
                $table->id();
                $table->dateTime('ngaybatdau')->nullable();
                $table->dateTime('ngayketthuc')->nullable();
                $table->dateTime('ketthuc')->nullable();
                $table->integer('namhoc')->nullable();
                $table->integer('hocky')->nullable();
                $table->integer('trangthai')->default(1);
                $table->text('except')->nullable();
                $table->timestamps();
            });

            // Insert a default row for the current academic year
            $current = DB::table('table_namhoc_hocky')->where('hienhanh', 1)->first();
            if ($current) {
                DB::table('table_options_hocphi')->insert([
                    'ngaybatdau' => now()->toDateTimeString(),
                    'ngayketthuc' => now()->addMonths(2)->toDateTimeString(),
                    'ketthuc' => now()->addMonths(2)->toDateTimeString(),
                    'namhoc' => $current->id,
                    'hocky' => $current->hocky,
                    'trangthai' => 1,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_options_hocphi');
    }
};
