<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('table_giangvien')) {
            Schema::table('table_giangvien', function (Blueprint $table) {
                if (!Schema::hasColumn('table_giangvien', 'don_gia_jlpt')) {
                    $table->decimal('don_gia_jlpt', 14, 2)->nullable()->after('don_gia_gio')->comment('Đơn giá dạy lớp JLPT (VNĐ/giờ)');
                }
                if (!Schema::hasColumn('table_giangvien', 'don_gia_kaiwa')) {
                    $table->decimal('don_gia_kaiwa', 14, 2)->nullable()->after('don_gia_jlpt')->comment('Đơn giá dạy lớp Kaiwa (VNĐ/giờ)');
                }
            });
        }

        if (Schema::hasTable('table_settings')) {
            $defaultSettings = [
                [
                    'key' => 'center.salary_rate_jlpt',
                    'value' => '150000',
                    'label' => 'Đơn giá dạy lớp JLPT (VNĐ/giờ)',
                    'group' => 'center_salary',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'center.salary_rate_kaiwa',
                    'value' => '180000',
                    'label' => 'Đơn giá dạy lớp Kaiwa (VNĐ/giờ)',
                    'group' => 'center_salary',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];

            foreach ($defaultSettings as $setting) {
                $exists = DB::table('table_settings')->where('key', $setting['key'])->exists();
                if (!$exists) {
                    DB::table('table_settings')->insert($setting);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('table_giangvien')) {
            Schema::table('table_giangvien', function (Blueprint $table) {
                if (Schema::hasColumn('table_giangvien', 'don_gia_kaiwa')) {
                    $table->dropColumn('don_gia_kaiwa');
                }
                if (Schema::hasColumn('table_giangvien', 'don_gia_jlpt')) {
                    $table->dropColumn('don_gia_jlpt');
                }
            });
        }

        if (Schema::hasTable('table_settings')) {
            DB::table('table_settings')->whereIn('key', ['center.salary_rate_jlpt', 'center.salary_rate_kaiwa'])->delete();
        }
    }
};
