<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Add is_center boolean flag to table_sinhvien and table_giangvien.
 * Seed test accounts for center module.
 */
class AddCenterFlags extends Migration
{
    public function up()
    {
        // Add is_center to students
        if (!Schema::hasColumn('table_sinhvien', 'is_center')) {
            Schema::table('table_sinhvien', function (Blueprint $table) {
                $table->tinyInteger('is_center')->default(0)->after('email');
            });
        }

        // Add is_center to teachers
        if (!Schema::hasColumn('table_giangvien', 'is_center')) {
            Schema::table('table_giangvien', function (Blueprint $table) {
                $table->tinyInteger('is_center')->default(0)->after('email');
            });
        }

        // Seed: mark SV 17IT011 as center student
        DB::table('table_sinhvien')
            ->where('masv', '17IT011')
            ->update(['is_center' => 1]);

        // Seed: mark GV ndviet as center teacher
        DB::table('table_giangvien')
            ->where('email', 'ndviet@ptit.ig-sol.com')
            ->update(['is_center' => 1]);

        // Seed: add tdhung as center admin in user_permissions
        $exists = DB::table('table_user_permissions')
            ->where('email', 'tdhung@ptit.ig-sol.com')
            ->exists();

        if (!$exists) {
            $gv = DB::table('table_giangvien')
                ->where('email', 'tdhung@ptit.ig-sol.com')
                ->first();

            DB::table('table_user_permissions')->insert([
                'id_gv' => $gv->id ?? null,
                'email' => 'tdhung@ptit.ig-sol.com',
                'login_role' => 'trungtam_admin',
                'redirect_route' => 'ad.center.program.index',
                'session_flags' => json_encode([
                    'emailtrungtam' => 'admin',
                    'emailgv' => 'email',
                ]),
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            // Update existing to include center admin flag
            $existing = DB::table('table_user_permissions')
                ->where('email', 'tdhung@ptit.ig-sol.com')
                ->first();

            $flags = json_decode($existing->session_flags ?? '{}', true) ?: [];
            $flags['emailtrungtam'] = 'admin';

            DB::table('table_user_permissions')
                ->where('email', 'tdhung@ptit.ig-sol.com')
                ->update([
                    'session_flags' => json_encode($flags),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down()
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->dropColumn('is_center');
        });
        Schema::table('table_giangvien', function (Blueprint $table) {
            $table->dropColumn('is_center');
        });
        DB::table('table_user_permissions')
            ->where('email', 'tdhung@ptit.ig-sol.com')
            ->where('login_role', 'trungtam_admin')
            ->delete();
    }
}
