<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Update saved student leave notice periods to two hours.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_config_baonghi')) {
            return;
        }

        DB::table('table_center_config_baonghi')
            ->update(['hv_min_advance_minutes' => 120]);

        Schema::table('table_center_config_baonghi', function (Blueprint $table): void {
            $table->integer('hv_min_advance_minutes')->default(120)->change();
        });
    }

    /**
     * Keep the updated notice periods on rollback.
     *
     * @return void
     */
    public function down(): void
    {
    }
};
