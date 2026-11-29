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
        if (!Schema::hasTable('table_center_program_versions')) {
            Schema::create('table_center_program_versions', function (Blueprint $table) {
                $table->id();
                $table->string('ma', 50);
                $table->text('mo_ta')->nullable();
                $table->string('trang_thai', 50)->default('active');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('table_center_program')) {
            Schema::table('table_center_program', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_program', 'version_id')) {
                    $table->unsignedBigInteger('version_id')->nullable()->after('id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_program')) {
            Schema::table('table_center_program', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_program', 'version_id')) {
                    $table->dropColumn('version_id');
                }
            });
        }

        Schema::dropIfExists('table_center_program_versions');
    }
};
