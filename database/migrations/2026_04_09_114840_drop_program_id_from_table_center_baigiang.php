<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_baigiang', function (Blueprint $table) {
            $foreignKeys = DB::select(
                "SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                 WHERE TABLE_NAME = 'table_center_baigiang' 
                 AND COLUMN_NAME = 'program_id' 
                 AND CONSTRAINT_NAME = 'table_center_baigiang_program_id_foreign'"
            );

            if (!empty($foreignKeys)) {
                $table->dropForeign('table_center_baigiang_program_id_foreign');
            }

            $table->dropColumn('program_id');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_baigiang', function (Blueprint $table) {
            $table->unsignedBigInteger('program_id')->nullable()->after('monhoc_id');

            if (Schema::hasTable('table_center_program')) {
                $table->foreign('program_id')->references('id')->on('table_center_program')->onDelete('set null');
            }
        });
    }
};
