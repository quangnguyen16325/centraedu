<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    private const SOURCE_TABLE = 'table_center_referral_source';
    private const VISIT_TABLE = 'table_center_referral_visit';
    private const LEAD_TABLE = 'table_center_leads';
    private const ATTEMPT_TABLE = 'table_center_exam_attempt';

    /**
     * Create referral tracking tables and attribution columns.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(self::SOURCE_TABLE)) {
            Schema::create(self::SOURCE_TABLE, function (Blueprint $table): void {
                $table->bigIncrements('id');
                $table->string('code', 50)->unique();
                $table->string('name', 255);
                $table->string('source_type', 20)->default('other');
                $table->string('center_name', 255)->nullable();
                $table->string('owner_name', 255)->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->string('created_by', 255)->nullable();
                $table->timestamps();

                $table->index(['is_active', 'source_type']);
            });
        }

        if (!Schema::hasTable(self::VISIT_TABLE)) {
            Schema::create(self::VISIT_TABLE, function (Blueprint $table): void {
                $table->bigIncrements('id');
                $table->string('ref_code', 50);
                $table->string('visitor_id', 64);
                $table->string('landing_path', 255)->nullable();
                $table->unsignedBigInteger('lead_id')->nullable();
                $table->string('masv', 20)->nullable();
                $table->timestamp('created_at')->nullable();

                $table->index(['ref_code', 'created_at']);
                $table->index('visitor_id');
            });
        }

        $this->addAttributionColumns(self::LEAD_TABLE, 'center_leads_last_ref_idx');
        $this->addAttributionColumns(self::ATTEMPT_TABLE, 'center_exam_attempt_last_ref_idx');
    }

    /**
     * Drop referral tracking tables and attribution columns.
     *
     * @return void
     */
    public function down(): void
    {
        $this->dropAttributionColumns(self::ATTEMPT_TABLE, 'center_exam_attempt_last_ref_idx');
        $this->dropAttributionColumns(self::LEAD_TABLE, 'center_leads_last_ref_idx');

        Schema::dropIfExists(self::VISIT_TABLE);
        Schema::dropIfExists(self::SOURCE_TABLE);
    }

    /**
     * Add first/last touch referral columns to one table.
     *
     * @param string $tableName
     * @param string $indexName
     *
     * @return void
     */
    private function addAttributionColumns(string $tableName, string $indexName): void
    {
        if (!Schema::hasTable($tableName)) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
            if (!Schema::hasColumn($tableName, 'first_ref_code')) {
                $table->string('first_ref_code', 50)->nullable();
            }

            if (!Schema::hasColumn($tableName, 'last_ref_code')) {
                $table->string('last_ref_code', 50)->nullable();
            }
        });

        if (Schema::hasIndex($tableName, $indexName)) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($indexName): void {
            $table->index(['last_ref_code', 'created_at'], $indexName);
        });
    }

    /**
     * Drop first/last touch referral columns from one table.
     *
     * @param string $tableName
     * @param string $indexName
     *
     * @return void
     */
    private function dropAttributionColumns(string $tableName, string $indexName): void
    {
        if (!Schema::hasTable($tableName)) {
            return;
        }

        if (Schema::hasIndex($tableName, $indexName)) {
            Schema::table($tableName, function (Blueprint $table) use ($indexName): void {
                $table->dropIndex($indexName);
            });
        }

        Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
            foreach (['last_ref_code', 'first_ref_code'] as $column) {
                if (Schema::hasColumn($tableName, $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
