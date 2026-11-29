<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_orders', 'payos_order_code')) {
                $table->bigInteger('payos_order_code')->nullable()->after('payment_proof');
            }
            if (!Schema::hasColumn('table_center_orders', 'payos_checkout_url')) {
                $table->text('payos_checkout_url')->nullable()->after('payos_order_code');
            }
            if (!Schema::hasColumn('table_center_orders', 'payos_transaction_id')) {
                $table->string('payos_transaction_id', 100)->nullable()->after('payos_checkout_url');
            }
            if (!Schema::hasColumn('table_center_orders', 'vat_requested')) {
                $table->tinyInteger('vat_requested')->default(0)->after('payos_transaction_id');
            }
            if (!Schema::hasColumn('table_center_orders', 'vat_company_name')) {
                $table->string('vat_company_name')->nullable()->after('vat_requested');
            }
            if (!Schema::hasColumn('table_center_orders', 'vat_tax_code')) {
                $table->string('vat_tax_code', 50)->nullable()->after('vat_company_name');
            }
            if (!Schema::hasColumn('table_center_orders', 'vat_address')) {
                $table->text('vat_address')->nullable()->after('vat_tax_code');
            }
            if (!Schema::hasColumn('table_center_orders', 'vat_email')) {
                $table->string('vat_email')->nullable()->after('vat_address');
            }
            if (!Schema::hasColumn('table_center_orders', 'vat_phone')) {
                $table->string('vat_phone', 20)->nullable()->after('vat_email');
            }
            if (!Schema::hasColumn('table_center_orders', 'ghi_chu')) {
                $table->text('ghi_chu')->nullable()->after('vat_phone');
            }
            if (!Schema::hasColumn('table_center_orders', 'is_guest_checkout')) {
                $table->tinyInteger('is_guest_checkout')->default(0)->after('ghi_chu');
            }
            if (!Schema::hasColumn('table_center_orders', 'guest_temp_password')) {
                $table->string('guest_temp_password')->nullable()->after('is_guest_checkout');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_orders', function (Blueprint $table) {
            $columns = [
                'payos_order_code', 'payos_checkout_url', 'payos_transaction_id',
                'vat_requested', 'vat_company_name', 'vat_tax_code',
                'vat_address', 'vat_email', 'vat_phone',
                'ghi_chu', 'is_guest_checkout', 'guest_temp_password',
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('table_center_orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
