<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add homework submission idempotency and attachment storage.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasColumn('table_center_bai_tap_nop', 'idempotency_key')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->string('idempotency_key', 100)->nullable()->after('file_dinh_kem');
                $table->unique(['bai_tap_id', 'masv', 'idempotency_key'], 'homework_submission_idempotency_unique');
            });
        }

        if (!Schema::hasTable('table_center_bai_tap_nop_attachment')) {
            Schema::create('table_center_bai_tap_nop_attachment', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('submission_id');
                $table->string('file_path', 2048);
                $table->string('file_name');
                $table->char('file_hash', 64);
                $table->string('mime_type', 150)->nullable();
                $table->unsignedBigInteger('size_bytes')->default(0);
                $table->timestamps();

                $table->foreign('submission_id')
                    ->references('id')
                    ->on('table_center_bai_tap_nop')
                    ->cascadeOnDelete();
                $table->index('submission_id');
                $table->unique(['submission_id', 'file_hash'], 'homework_submission_attachment_unique');
            });
        }
    }

    /**
     * Remove homework submission idempotency and attachment storage.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_bai_tap_nop_attachment');

        if (Schema::hasColumn('table_center_bai_tap_nop', 'idempotency_key')) {
            Schema::table('table_center_bai_tap_nop', function (Blueprint $table) {
                $table->dropUnique('homework_submission_idempotency_unique');
                $table->dropColumn('idempotency_key');
            });
        }
    }
};
