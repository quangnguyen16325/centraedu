<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_class_assignment_requests')) {
            Schema::table('table_center_class_assignment_requests', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_class_assignment_requests', 'trang_thai') && Schema::hasColumn('table_center_class_assignment_requests', 'created_at')) {
                    $table->index(['trang_thai', 'created_at'], 'idx_center_class_assign_status_created');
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
        if (Schema::hasTable('table_center_class_assignment_requests')) {
            Schema::table('table_center_class_assignment_requests', function (Blueprint $table) {
                $table->dropIndex('idx_center_class_assign_status_created');
            });
        }
    }
};
