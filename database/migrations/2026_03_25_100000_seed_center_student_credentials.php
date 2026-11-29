<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SeedCenterStudentCredentials extends Migration
{
    public function up()
    {
        // Ensure password column exists
        if (!Schema::hasColumn('table_sinhvien', 'password')) {
            Schema::table('table_sinhvien', function ($table) {
                $table->string('password', 255)->nullable()->after('email');
            });
        }

        // Ensure is_activated column exists
        if (!Schema::hasColumn('table_sinhvien', 'is_activated')) {
            Schema::table('table_sinhvien', function ($table) {
                $table->tinyInteger('is_activated')->default(0)->after('password');
            });
        }

        // Set password + is_activated for center student 17IT011
        DB::table('table_sinhvien')
            ->where('masv', '17IT011')
            ->update([
                'password' => Hash::make('123456'),
                'is_activated' => 1,
            ]);
    }

    public function down()
    {
        // Revert 17IT011 credentials
        DB::table('table_sinhvien')
            ->where('masv', '17IT011')
            ->update([
                'password' => null,
                'is_activated' => 0,
            ]);
    }
}
