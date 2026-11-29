<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::table('table_center_program_hocphan', function (Blueprint $table): void {
            $table->text('giao_trinh_files')->nullable()->after('sessions_json');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_program_hocphan', function (Blueprint $table): void {
            $table->dropColumn('giao_trinh_files');
        });
    }
};
