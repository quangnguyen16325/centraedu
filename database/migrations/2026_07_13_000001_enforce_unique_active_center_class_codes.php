<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    private const TABLE = 'table_center_lophocphan';
    private const ACTIVE_CODE_COLUMN = 'active_ma_lop';
    private const ACTIVE_CODE_UNIQUE_INDEX = 'uq_center_lhp_active_code';
    private const CODE_MAX_LENGTH = 50;
    private const PREFIX_ONLY_PATTERN = '^[0-9]{4}-[0-9]{2}-$';

    /**
     * Enforce unique class codes for active classes.
     *
     * @return void
     */
    public function up(): void
    {
        $this->repairInvalidCodes();
        $this->repairDuplicateCodes();

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement(sprintf(
                'ALTER TABLE `%s` ADD COLUMN `%s` VARCHAR(%d) GENERATED ALWAYS AS (CASE WHEN `deleted_at` IS NULL THEN `ma_lop` ELSE NULL END) STORED, ADD UNIQUE INDEX `%s` (`%s`)',
                self::TABLE,
                self::ACTIVE_CODE_COLUMN,
                self::CODE_MAX_LENGTH,
                self::ACTIVE_CODE_UNIQUE_INDEX,
                self::ACTIVE_CODE_COLUMN
            ));
        }
    }

    /**
     * Remove the active class code constraint.
     *
     * @return void
     */
    public function down(): void
    {
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement(sprintf(
                'ALTER TABLE `%s` DROP INDEX `%s`, DROP COLUMN `%s`',
                self::TABLE,
                self::ACTIVE_CODE_UNIQUE_INDEX,
                self::ACTIVE_CODE_COLUMN
            ));
        }
    }

    /**
     * Repair empty and prefix-only class codes.
     *
     * @return void
     */
    private function repairInvalidCodes(): void
    {
        DB::table(self::TABLE)
            ->whereNull('deleted_at')
            ->where(function ($query): void {
                $query->whereNull('ma_lop')
                    ->orWhereRaw("TRIM(`ma_lop`) = ''")
                    ->orWhereRaw('TRIM(`ma_lop`) REGEXP ?', [self::PREFIX_ONLY_PATTERN]);
            })
            ->orderBy('id')
            ->chunkById(100, function ($classes): void {
                foreach ($classes as $class) {
                    $prefix = $this->resolveCodePrefix($class->ma_lop, $class->created_at);
                    $classCode = $this->findAvailableCode($prefix . 'CLASS-' . $class->id, (int)$class->id);

                    DB::table(self::TABLE)
                        ->where('id', $class->id)
                        ->update(['ma_lop' => $classCode]);
                }
            }, 'id');
    }

    /**
     * Repair duplicate active class codes while preserving the first record.
     *
     * @return void
     */
    private function repairDuplicateCodes(): void
    {
        $duplicateCodes = DB::table(self::TABLE)
            ->whereNull('deleted_at')
            ->select('ma_lop')
            ->groupBy('ma_lop')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('ma_lop');

        foreach ($duplicateCodes as $duplicateCode) {
            $duplicateIds = DB::table(self::TABLE)
                ->whereNull('deleted_at')
                ->where('ma_lop', $duplicateCode)
                ->orderBy('id')
                ->pluck('id');

            foreach ($duplicateIds->slice(1) as $duplicateId) {
                $classCode = $this->findAvailableCode($duplicateCode . '-' . $duplicateId, (int)$duplicateId);

                DB::table(self::TABLE)
                    ->where('id', $duplicateId)
                    ->update(['ma_lop' => $classCode]);
            }
        }
    }

    /**
     * Find an available active class code.
     *
     * @param string $baseCode
     * @param int $classId
     *
     * @return string
     */
    private function findAvailableCode(string $baseCode, int $classId): string
    {
        $sequence = 1;
        $candidate = $this->fitCode($baseCode, '');

        while ($this->activeCodeExists($candidate, $classId)) {
            $sequence++;
            $suffix = '-' . $sequence;
            $candidate = $this->fitCode($baseCode, $suffix);
        }

        return $candidate;
    }

    /**
     * Fit a class code within the database column length.
     *
     * @param string $baseCode
     * @param string $suffix
     *
     * @return string
     */
    private function fitCode(string $baseCode, string $suffix): string
    {
        return mb_substr($baseCode, 0, self::CODE_MAX_LENGTH - mb_strlen($suffix)) . $suffix;
    }

    /**
     * Check whether an active class code is already used.
     *
     * @param string $classCode
     * @param int $excludeId
     *
     * @return bool
     */
    private function activeCodeExists(string $classCode, int $excludeId): bool
    {
        return DB::table(self::TABLE)
            ->whereNull('deleted_at')
            ->where('ma_lop', $classCode)
            ->where('id', '!=', $excludeId)
            ->exists();
    }

    /**
     * Resolve the date prefix for a repaired class code.
     *
     * @param string|null $classCode
     * @param string|null $createdAt
     *
     * @return string
     */
    private function resolveCodePrefix(?string $classCode, ?string $createdAt): string
    {
        $classCode = trim((string)$classCode);

        if (1 === preg_match('/^\d{4}-\d{2}-$/', $classCode)) {
            return $classCode;
        }

        $createdTimestamp = $createdAt ? strtotime($createdAt) : false;

        return date('Y-m-', false !== $createdTimestamp ? $createdTimestamp : time());
    }
};
