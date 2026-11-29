<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    private const TABLE = 'table_center_lophocphan';
    private const VISIBILITY_INDEX = 'idx_center_lhp_visibility';
    private const COURSE_INDEX = 'idx_center_lhp_khoa_hoc_id';

    /**
     * Add class lifecycle and visibility fields.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(self::TABLE)) {
            return;
        }

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement(
                'ALTER TABLE `' . self::TABLE . '` MODIFY COLUMN `trang_thai` '
                . "ENUM('draft','active','completed','locked','cancelled') NOT NULL DEFAULT 'draft'"
            );
        }

        DB::table(self::TABLE)
            ->where('trang_thai', 'completed')
            ->update(['trang_thai' => 'locked']);

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement(
                'ALTER TABLE `' . self::TABLE . '` MODIFY COLUMN `trang_thai` '
                . "ENUM('draft','active','locked','cancelled') NOT NULL DEFAULT 'draft'"
            );
        }

        if (!Schema::hasColumn(self::TABLE, 'visibility')) {
            Schema::table(self::TABLE, function (Blueprint $table): void {
                $table->enum('visibility', ['public', 'private'])
                    ->default('public')
                    ->after('trang_thai');
            });

            if ('sqlite' !== DB::getDriverName()) {
                DB::statement(
                    'ALTER TABLE `' . self::TABLE . '` MODIFY COLUMN `visibility` '
                    . "ENUM('public','private') NOT NULL DEFAULT 'private'"
                );
            }
        }

        $this->addIndexIfMissing('visibility', self::VISIBILITY_INDEX);
        $this->addIndexIfMissing('khoa_hoc_id', self::COURSE_INDEX);
    }

    /**
     * Remove class lifecycle and visibility fields.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable(self::TABLE)) {
            return;
        }

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement(
                'ALTER TABLE `' . self::TABLE . '` MODIFY COLUMN `trang_thai` '
                . "ENUM('draft','active','completed','locked','cancelled') NOT NULL DEFAULT 'draft'"
            );
        }

        DB::table(self::TABLE)
            ->where('trang_thai', 'locked')
            ->update(['trang_thai' => 'completed']);

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement(
                'ALTER TABLE `' . self::TABLE . '` MODIFY COLUMN `trang_thai` '
                . "ENUM('draft','active','completed','cancelled') NOT NULL DEFAULT 'draft'"
            );
        }

        if (Schema::hasColumn(self::TABLE, 'visibility')) {
            Schema::table(self::TABLE, function (Blueprint $table): void {
                $table->dropColumn('visibility');
            });
        }

        $this->dropIndexIfPresent(self::COURSE_INDEX);
    }

    /**
     * Add an index when it does not exist.
     *
     * @param string $column
     * @param string $index
     *
     * @return void
     */
    private function addIndexIfMissing(string $column, string $index): void
    {
        if ($this->indexExists($index)) {
            return;
        }

        Schema::table(self::TABLE, function (Blueprint $table) use ($column, $index): void {
            $table->index($column, $index);
        });
    }

    /**
     * Drop an index when it exists.
     *
     * @param string $index
     *
     * @return void
     */
    private function dropIndexIfPresent(string $index): void
    {
        if (!$this->indexExists($index)) {
            return;
        }

        Schema::table(self::TABLE, function (Blueprint $table) use ($index): void {
            $table->dropIndex($index);
        });
    }

    /**
     * Check whether an index exists.
     *
     * @param string $index
     *
     * @return bool
     */
    private function indexExists(string $index): bool
    {
        $database = DB::getDatabaseName();

        return DB::table('information_schema.statistics')
            ->where('table_schema', $database)
            ->where('table_name', self::TABLE)
            ->where('index_name', $index)
            ->exists();
    }
};
