<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::table('table_center_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_orders', 'invoice_pdf_path')) {
                $table->string('invoice_pdf_path')->nullable()->after('vat_phone');
            }

            if (!Schema::hasColumn('table_center_orders', 'invoice_sent_at')) {
                $table->timestamp('invoice_sent_at')->nullable()->after('invoice_pdf_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_orders', function (Blueprint $table) {
            foreach (['invoice_pdf_path', 'invoice_sent_at'] as $column) {
                if (Schema::hasColumn('table_center_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
