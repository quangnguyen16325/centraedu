<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            $table->json('programs_json')->nullable()->after('program_id')
                  ->comment('Danh sách chương trình chọn kèm thứ tự ưu tiên: [{id, thu_tu}]');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_lophocphan', function (Blueprint $table) {
            $table->dropColumn('programs_json');
        });
    }
};
