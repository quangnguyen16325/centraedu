<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    private const DOMAIN = 'thithu.kotora.edu.vn';

    private const CACHE_KEY = 'site_domain_map';

    /**
     * Register the Kotora mock exam domain.
     *
     * @return void
     */
    public function up(): void
    {
        $exists = DB::table('table_options')
            ->where('function', 'site_domain')
            ->where('value1', self::DOMAIN)
            ->exists();

        if (!$exists) {
            DB::table('table_options')->insert([
                // table_options.id may not be AUTO_INCREMENT, so it is set explicitly.
                'id' => (int)DB::table('table_options')->max('id') + 1,
                'function' => 'site_domain',
                'mota' => 'Domain thi thu Kotora',
                'value1' => self::DOMAIN,
                'value2' => 'exam',
                'value3' => null,
                'value4' => null,
                'value5' => null,
                'trangthai' => null,
            ]);
        }

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Remove the Kotora mock exam domain.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('table_options')
            ->where('function', 'site_domain')
            ->where('value1', self::DOMAIN)
            ->delete();

        Cache::forget(self::CACHE_KEY);
    }
};
