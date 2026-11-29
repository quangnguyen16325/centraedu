<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Reconcile missing columns and indexes caused by historical duplicate table migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_device_tokens')) {
            Schema::table('table_center_device_tokens', function (Blueprint $table): void {
                if (!Schema::hasColumn('table_center_device_tokens', 'device_name')) {
                    $table->string('device_name', 100)->nullable();
                }

                if (!Schema::hasColumn('table_center_device_tokens', 'app_version')) {
                    $table->string('app_version', 20)->nullable();
                }
            });
        }

        if (Schema::hasTable('table_center_diemdanh')) {
            $this->ensureIndex('table_center_diemdanh', 'idx_center_diemdanh_lhp', ['center_lhp_id']);
            $this->ensureIndex('table_center_diemdanh', 'idx_center_diemdanh_ngay', ['ngay']);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_diemdanh')) {
            $this->dropIndexIfExists('table_center_diemdanh', 'idx_center_diemdanh_lhp');
            $this->dropIndexIfExists('table_center_diemdanh', 'idx_center_diemdanh_ngay');
        }

        if (Schema::hasTable('table_center_device_tokens')) {
            Schema::table('table_center_device_tokens', function (Blueprint $table): void {
                $columns = array_values(array_filter(
                    ['device_name', 'app_version'],
                    static fn (string $column): bool => Schema::hasColumn('table_center_device_tokens', $column)
                ));

                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }

    /**
     * Create an index only if neither the named index nor an index on the same column exists.
     *
     * @param string $tableName
     * @param string $indexName
     * @param array $columns
     *
     * @return void
     */
    private function ensureIndex(string $tableName, string $indexName, array $columns): void
    {
        if ($this->hasIndex($tableName, $indexName, $columns)) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($indexName, $columns): void {
            $table->index($columns, $indexName);
        });
    }

    /**
     * Drop an index only if it exists.
     *
     * @param string $tableName
     * @param string $indexName
     *
     * @return void
     */
    private function dropIndexIfExists(string $tableName, string $indexName): void
    {
        if (!$this->hasIndex($tableName, $indexName)) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($indexName): void {
            $table->dropIndex($indexName);
        });
    }

    /**
     * Check whether an index exists on MySQL or SQLite.
     *
     * @param string $tableName
     * @param string $indexName
     * @param array $columns
     *
     * @return bool
     */
    private function hasIndex(string $tableName, string $indexName, array $columns = []): bool
    {
        $driver = DB::getDriverName();

        if ('sqlite' === $driver) {
            $indexes = DB::select("PRAGMA index_list('{$tableName}')");

            foreach ($indexes as $index) {
                if (($index->name ?? null) === $indexName) {
                    return true;
                }
            }

            return false;
        }

        if ('mysql' === $driver || 'mariadb' === $driver) {
            $existsByName = DB::select(
                'SELECT 1 FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ? LIMIT 1',
                [$tableName, $indexName]
            );

            if (!empty($existsByName)) {
                return true;
            }

            if (1 === count($columns)) {
                $existsByColumn = DB::select(
                    'SELECT 1 FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ? AND seq_in_index = 1 LIMIT 1',
                    [$tableName, $columns[0]]
                );

                return !empty($existsByColumn);
            }
        }

        return false;
    }
};
