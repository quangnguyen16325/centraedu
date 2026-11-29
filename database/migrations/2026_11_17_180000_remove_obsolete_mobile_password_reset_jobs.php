<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Remove pending recovery jobs whose handler has been retired.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('jobs')) {
            DB::table('jobs')->where('queue', 'password-reset')->whereNull('reserved_at')
                ->where('payload->displayName', 'App\\Jobs\\SendMobilePasswordResetJob')->delete();
        }
    }

    /**
     * Leave obsolete recovery requests discarded after rollback.
     *
     * @return void
     */
    public function down(): void
    {
    }
};
