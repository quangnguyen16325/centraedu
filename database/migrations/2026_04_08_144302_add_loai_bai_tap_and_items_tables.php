<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('table_center_bai_tap', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_bai_tap', 'loai_bai_tap')) {
                $table->string('loai_bai_tap')->default('text')->comment('text | file');
            }
        });

        if (!Schema::hasTable('table_center_bai_tap_items')) {
            Schema::create('table_center_bai_tap_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('bai_tap_id');
                $table->longText('noi_dung')->nullable();
                $table->string('ghi_chu')->nullable();
                $table->integer('thu_tu')->default(0);
                $table->timestamps();

                $table->index('bai_tap_id');
            });
        }

        if (!Schema::hasTable('table_center_bai_tap_files')) {
            Schema::create('table_center_bai_tap_files', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('bai_tap_id');
                $table->string('file_name');
                $table->string('file_path');
                $table->string('ghi_chu')->nullable();
                $table->integer('thu_tu')->default(0);
                $table->timestamps();

                $table->index('bai_tap_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_bai_tap_files');
        Schema::dropIfExists('table_center_bai_tap_items');

        Schema::table('table_center_bai_tap', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_bai_tap', 'loai_bai_tap')) {
                $table->dropColumn('loai_bai_tap');
            }
        });
    }
};
