<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_exam_question', function (Blueprint $table) {
            $table->unsignedBigInteger('group_ref_id')->nullable()->after('sort_order');
            $table->string('group_file', 500)->nullable()->after('group_ref_id');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_exam_question', function (Blueprint $table) {
            $table->dropColumn(['group_ref_id', 'group_file']);
        });
    }
};
