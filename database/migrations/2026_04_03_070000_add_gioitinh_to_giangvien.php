<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('table_giangvien', function (Blueprint $table) {
            if (!Schema::hasColumn('table_giangvien', 'gioitinh')) {
                $table->tinyInteger('gioitinh')->nullable()->after('ten');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_giangvien', function (Blueprint $table) {
            $table->dropColumn('gioitinh');
        });
    }
};
