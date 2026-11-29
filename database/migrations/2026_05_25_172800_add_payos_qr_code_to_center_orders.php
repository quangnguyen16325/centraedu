<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_orders', 'payos_qr_code')) {
                $table->longText('payos_qr_code')->nullable()->after('payos_checkout_url');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_orders', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_orders', 'payos_qr_code')) {
                $table->dropColumn('payos_qr_code');
            }
        });
    }
};
