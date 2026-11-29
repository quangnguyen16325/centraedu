<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_baigiang_versions')) {
            Schema::create('table_center_baigiang_versions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('baigiang_id');
                $table->unsignedInteger('version_number')->default(1);
                $table->string('file_path', 500)->nullable();
                $table->string('r2_key', 500)->nullable();
                $table->text('url')->nullable();
                $table->string('storage_type', 20)->default('r2_protected');
                $table->string('file_name', 255)->nullable();
                $table->unsignedBigInteger('file_size_bytes')->default(0);
                $table->unsignedInteger('duration_seconds')->default(0);
                $table->string('uploaded_by', 100)->nullable();
                $table->text('change_note')->nullable();
                $table->boolean('is_current')->default(false);
                $table->timestamp('created_at')->useCurrent();

                $table->index('baigiang_id', 'idx_bg_versions_baigiang');
                $table->index(['baigiang_id', 'is_current'], 'idx_bg_versions_current');
                $table->unique(['baigiang_id', 'version_number'], 'uniq_bg_version');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_baigiang_versions');
    }
};
