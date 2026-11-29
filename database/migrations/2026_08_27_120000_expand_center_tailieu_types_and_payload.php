<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_tailieu')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement("ALTER TABLE table_center_tailieu MODIFY COLUMN loai VARCHAR(50) NOT NULL DEFAULT 'pdf'");
            }

            Schema::table('table_center_tailieu', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_tailieu', 'payload')) {
                    $table->json('payload')->nullable()->after('mo_ta');
                }

                if (!Schema::hasColumn('table_center_tailieu', 'attach_count')) {
                    $table->unsignedInteger('attach_count')->default(0)->after('download_count');
                }
            });
        }

        if (Schema::hasTable('table_center_baigiang')) {
            if ('sqlite' !== DB::getDriverName()) {
                DB::statement("ALTER TABLE table_center_baigiang MODIFY COLUMN loai VARCHAR(50) NOT NULL DEFAULT 'video'");
            }
            
            Schema::table('table_center_baigiang', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_baigiang', 'payload')) {
                    $table->json('payload')->nullable()->after('mo_ta');
                }

                if (!Schema::hasColumn('table_center_baigiang', 'attach_count')) {
                    $table->unsignedInteger('attach_count')->default(0)->after('view_count');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_tailieu')) {
            Schema::table('table_center_tailieu', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_tailieu', 'payload')) {
                    $table->dropColumn('payload');
                }

                if (Schema::hasColumn('table_center_tailieu', 'attach_count')) {
                    $table->dropColumn('attach_count');
                }
            });
        }

        if (Schema::hasTable('table_center_baigiang')) {
            Schema::table('table_center_baigiang', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_baigiang', 'payload')) {
                    $table->dropColumn('payload');
                }

                if (Schema::hasColumn('table_center_baigiang', 'attach_count')) {
                    $table->dropColumn('attach_count');
                }
            });
        }
    }
};
