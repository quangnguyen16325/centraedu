<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Enhance question group header ───
        Schema::table('table_center_question_group', function (Blueprint $table) {
            $table->text('tieu_de')->nullable()->after('ten_nhom');
            $table->string('file_dinh_kem', 500)->nullable()->after('tieu_de');
            $table->unsignedInteger('so_cau_tron')->default(0)->after('file_dinh_kem');
        });

        // ─── Enhance group items — embed question data directly ───
        Schema::table('table_center_question_group_item', function (Blueprint $table) {
            // Make question_id nullable (questions are now embedded)
            $table->unsignedBigInteger('question_id')->nullable()->change();

            // Embedded question fields
            $table->string('loai_cau_hoi', 20)->default('TL_DAI')->after('question_id');
            $table->enum('do_kho', ['de', 'trung_binh', 'kho'])->default('trung_binh')->after('loai_cau_hoi');
            $table->text('noi_dung')->nullable()->after('do_kho');
            $table->string('file_dinh_kem', 500)->nullable()->after('noi_dung');
            $table->json('dap_an')->nullable()->after('file_dinh_kem');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_question_group_item', function (Blueprint $table) {
            $table->dropColumn(['loai_cau_hoi', 'do_kho', 'noi_dung', 'file_dinh_kem', 'dap_an']);
        });

        Schema::table('table_center_question_group', function (Blueprint $table) {
            $table->dropColumn(['tieu_de', 'file_dinh_kem', 'so_cau_tron']);
        });
    }
};
