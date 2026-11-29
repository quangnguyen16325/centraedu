<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('table_center_program')) {
            return;
        }

        Schema::table('table_center_program', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_program', 'diem_manh')) {
                $table->text('diem_manh')->nullable()->after('muc_tieu');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('table_center_program')) {
            return;
        }

        Schema::table('table_center_program', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_program', 'diem_manh')) {
                $table->dropColumn('diem_manh');
            }
        });
    }
};
