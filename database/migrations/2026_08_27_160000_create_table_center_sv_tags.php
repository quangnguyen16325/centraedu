<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_sv_tags')) {
            return;
        }

        Schema::create('table_center_sv_tags', function (Blueprint $table) {
            $table->id();
            $table->string('masv', 50);
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('tag_key', 50);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->string('created_by', 120)->nullable();
            $table->string('removed_by', 120)->nullable();
            $table->timestamp('removed_at')->nullable();
            $table->timestamps();

            $table->unique(['masv', 'center_lhp_id', 'tag_key'], 'uq_center_sv_tag_enrollment');
            $table->index(['center_lhp_id', 'is_active'], 'idx_center_sv_tag_class_active');
            $table->index(['masv', 'is_active'], 'idx_center_sv_tag_masv_active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_sv_tags');
    }
};
