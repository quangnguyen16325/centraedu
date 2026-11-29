<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    private const TABLE = 'table_center_lophocphan';
    private const INDEX = 'idx_center_lhp_participant_visibility';

    /**
     * Add participant visibility without changing legacy class visibility.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(self::TABLE)) {
            return;
        }

        if (!Schema::hasColumn(self::TABLE, 'participant_visibility')) {
            Schema::table(self::TABLE, function (Blueprint $table): void {
                $table->enum('participant_visibility', ['public', 'private'])
                    ->default('public')
                    ->after('visibility');
            });
        }

        DB::table(self::TABLE)
            ->whereNull('participant_visibility')
            ->update(['participant_visibility' => 'public']);

        if (!$this->indexExists()) {
            Schema::table(self::TABLE, function (Blueprint $table): void {
                $table->index('participant_visibility', self::INDEX);
            });
        }
    }

    /**
     * Remove participant visibility.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable(self::TABLE) || !Schema::hasColumn(self::TABLE, 'participant_visibility')) {
            return;
        }

        if ($this->indexExists()) {
            Schema::table(self::TABLE, function (Blueprint $table): void {
                $table->dropIndex(self::INDEX);
            });
        }

        Schema::table(self::TABLE, function (Blueprint $table): void {
            $table->dropColumn('participant_visibility');
        });
    }

    /**
     * Check whether the participant visibility index exists.
     *
     * @return bool
     */
    private function indexExists(): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', self::TABLE)
            ->where('index_name', self::INDEX)
            ->exists();
    }
};
