<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Ensures the center.ig-sol.com domain mapping exists in table_options.
 *
 * DetectCenterDomain middleware reads from table_options WHERE function = 'site_domain'
 * to decide if the current request is a center domain. Without this seed row,
 * config('app.is_center') is always false → all center routes return 404.
 *
 * This migration was created because commit 65c15163 introduced the middleware
 * but omitted the data seed, causing production to show the university UI on center.ig-sol.com.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Idempotent: only insert if the record does not already exist
        $exists = DB::table('table_options')
            ->where('function', 'site_domain')
            ->where('value1', 'center.ig-sol.com')
            ->exists();

        if (!$exists) {
            DB::table('table_options')->insert([
                'function' => 'site_domain',
                'mota'     => 'Domain trung tam dao tao',
                'value1'   => 'center.ig-sol.com',
                'value2'   => 'center',
                'value3'   => null,
                'value4'   => null,
                'value5'   => null,
                'trangthai' => null,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('table_options')
            ->where('function', 'site_domain')
            ->where('value1', 'center.ig-sol.com')
            ->delete();
    }
};
