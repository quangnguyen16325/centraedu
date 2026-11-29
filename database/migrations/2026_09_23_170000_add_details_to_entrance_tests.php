<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add descriptive fields to entrance tests.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_kiemtra_dauvao', function (Blueprint $table): void {
            if (!Schema::hasColumn('table_center_kiemtra_dauvao', 'description')) {
                $table->text('description')->nullable()->after('title');
            }

            if (!Schema::hasColumn('table_center_kiemtra_dauvao', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
        });
    }

    /**
     * Remove descriptive fields from entrance tests.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_kiemtra_dauvao', function (Blueprint $table): void {
            if (Schema::hasColumn('table_center_kiemtra_dauvao', 'image')) {
                $table->dropColumn('image');
            }

            if (Schema::hasColumn('table_center_kiemtra_dauvao', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
