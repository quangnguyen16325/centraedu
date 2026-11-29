<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Add performance composite indexes for AI Insights report.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_ai_alerts')) {
            if (!Schema::hasIndex('table_center_ai_alerts', 'idx_ai_alerts_created_at')) {
                Schema::table('table_center_ai_alerts', function (Blueprint $table): void {
                    $table->index('created_at', 'idx_ai_alerts_created_at');
                });
            }

            if (!Schema::hasIndex('table_center_ai_alerts', 'idx_ai_alerts_resolved_created')) {
                Schema::table('table_center_ai_alerts', function (Blueprint $table): void {
                    $table->index(['is_resolved', 'created_at'], 'idx_ai_alerts_resolved_created');
                });
            }

            if (!Schema::hasIndex('table_center_ai_alerts', 'idx_ai_alerts_read_created')) {
                Schema::table('table_center_ai_alerts', function (Blueprint $table): void {
                    $table->index(['is_read', 'created_at'], 'idx_ai_alerts_read_created');
                });
            }

            if (!Schema::hasIndex('table_center_ai_alerts', 'idx_ai_alerts_severity_created')) {
                Schema::table('table_center_ai_alerts', function (Blueprint $table): void {
                    $table->index(['severity', 'created_at'], 'idx_ai_alerts_severity_created');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_ai_alerts')) {
            if (Schema::hasIndex('table_center_ai_alerts', 'idx_ai_alerts_created_at')) {
                Schema::table('table_center_ai_alerts', function (Blueprint $table): void {
                    $table->dropIndex('idx_ai_alerts_created_at');
                });
            }

            if (Schema::hasIndex('table_center_ai_alerts', 'idx_ai_alerts_resolved_created')) {
                Schema::table('table_center_ai_alerts', function (Blueprint $table): void {
                    $table->dropIndex('idx_ai_alerts_resolved_created');
                });
            }

            if (Schema::hasIndex('table_center_ai_alerts', 'idx_ai_alerts_read_created')) {
                Schema::table('table_center_ai_alerts', function (Blueprint $table): void {
                    $table->dropIndex('idx_ai_alerts_read_created');
                });
            }

            if (Schema::hasIndex('table_center_ai_alerts', 'idx_ai_alerts_severity_created')) {
                Schema::table('table_center_ai_alerts', function (Blueprint $table): void {
                    $table->dropIndex('idx_ai_alerts_severity_created');
                });
            }
        }
    }
};
