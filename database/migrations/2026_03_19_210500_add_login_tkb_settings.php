<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $settings = [
            ['key' => 'login.show_tkb_sv', 'value' => '0', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'login.show_tkb_gv', 'value' => '0', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'login.show_tkb_admin', 'value' => '0', 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($settings as $s) {
            DB::table('table_settings')->updateOrInsert(
                ['key' => $s['key']],
                $s
            );
        }
    }

    public function down(): void
    {
        DB::table('table_settings')->whereIn('key', [
            'login.show_tkb_sv',
            'login.show_tkb_gv',
            'login.show_tkb_admin',
        ])->delete();
    }
};
