<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    private const TABLE = 'table_center_leads';
    private const SOURCE_INDEX = 'center_leads_utm_source_idx';
    private const CAMPAIGN_INDEX = 'center_leads_utm_campaign_idx';

    /**
     * Add UTM attribution columns to center leads.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(self::TABLE)) {
            return;
        }

        Schema::table(self::TABLE, function (Blueprint $table): void {
            if (!Schema::hasColumn(self::TABLE, 'utm_source')) {
                $table->string('utm_source', 191)->nullable()->after('last_ref_code');
            }

            if (!Schema::hasColumn(self::TABLE, 'utm_medium')) {
                $table->string('utm_medium', 500)->nullable()->after('utm_source');
            }

            if (!Schema::hasColumn(self::TABLE, 'utm_campaign')) {
                $table->string('utm_campaign', 191)->nullable()->after('utm_medium');
            }

            if (!Schema::hasColumn(self::TABLE, 'utm_landing_url')) {
                $table->text('utm_landing_url')->nullable()->after('utm_campaign');
            }
        });

        if (!Schema::hasIndex(self::TABLE, self::SOURCE_INDEX)) {
            Schema::table(self::TABLE, function (Blueprint $table): void {
                $table->index('utm_source', self::SOURCE_INDEX);
            });
        }

        if (!Schema::hasIndex(self::TABLE, self::CAMPAIGN_INDEX)) {
            Schema::table(self::TABLE, function (Blueprint $table): void {
                $table->index('utm_campaign', self::CAMPAIGN_INDEX);
            });
        }
    }

    /**
     * Remove UTM attribution columns from center leads.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable(self::TABLE)) {
            return;
        }

        foreach ([self::SOURCE_INDEX, self::CAMPAIGN_INDEX] as $index) {
            if (Schema::hasIndex(self::TABLE, $index)) {
                Schema::table(self::TABLE, function (Blueprint $table) use ($index): void {
                    $table->dropIndex($index);
                });
            }
        }

        Schema::table(self::TABLE, function (Blueprint $table): void {
            foreach (['utm_landing_url', 'utm_campaign', 'utm_medium', 'utm_source'] as $column) {
                if (Schema::hasColumn(self::TABLE, $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
