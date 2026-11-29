<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('table_center_diemdanh') && !Schema::hasColumn('table_center_diemdanh', 'session_id')) {
            Schema::table('table_center_diemdanh', function (Blueprint $table) {
                $table->unsignedBigInteger('session_id')->nullable()->after('center_lhp_id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('table_center_diemdanh') && Schema::hasColumn('table_center_diemdanh', 'session_id')) {
            Schema::table('table_center_diemdanh', function (Blueprint $table) {
                $table->dropIndex(['session_id']);
                $table->dropColumn('session_id');
            });
        }
    }
};
