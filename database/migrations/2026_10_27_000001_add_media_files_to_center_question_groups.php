<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Add ordered media lists for group questions and imported exam questions.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_question_group_item', function (Blueprint $table) {
            $table->json('media_files')->nullable()->after('file_dinh_kem');
        });

        Schema::table('table_center_exam_question', function (Blueprint $table) {
            $table->json('group_media_files')->nullable()->after('group_file');
        });
    }

    /**
     * Remove the added media slots.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_exam_question', function (Blueprint $table) {
            $table->dropColumn('group_media_files');
        });

        Schema::table('table_center_question_group_item', function (Blueprint $table) {
            $table->dropColumn('media_files');
        });
    }
};
