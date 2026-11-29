<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_program_hocphan', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_program_hocphan', 'sessions_json')) {
                $table->json('sessions_json')->nullable()->after('bat_buoc');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_program_hocphan', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_program_hocphan', 'sessions_json')) {
                $table->dropColumn('sessions_json');
            }
        });
    }
};
