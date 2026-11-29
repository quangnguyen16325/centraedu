<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    private const TABLE = 'table_center_online_session';
    private const LOOKUP_INDEX = 'center_session_bbb_auto_end_lookup';

    /**
     * Add automatic session ending metadata.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(self::TABLE)) {
            return;
        }

        Schema::table(self::TABLE, function (Blueprint $table) {
            if (!Schema::hasColumn(self::TABLE, 'auto_end_claimed_at')) {
                $table->dateTime('auto_end_claimed_at')->nullable();
            }

            if (!Schema::hasColumn(self::TABLE, 'auto_end_attempts')) {
                $table->unsignedTinyInteger('auto_end_attempts')->default(0);
            }

            if (!Schema::hasColumn(self::TABLE, 'auto_end_retry_at')) {
                $table->dateTime('auto_end_retry_at')->nullable();
            }
        });

        if (!Schema::hasIndex(self::TABLE, self::LOOKUP_INDEX)) {
            Schema::table(self::TABLE, function (Blueprint $table) {
                $table->index(
                    ['meeting_platform', 'ngay_hoc', 'gio_ket_thuc', 'trang_thai'],
                    self::LOOKUP_INDEX
                );
            });
        }
    }

    /**
     * Remove automatic session ending metadata.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable(self::TABLE)) {
            return;
        }

        if (Schema::hasIndex(self::TABLE, self::LOOKUP_INDEX)) {
            Schema::table(self::TABLE, function (Blueprint $table) {
                $table->dropIndex(self::LOOKUP_INDEX);
            });
        }

        $columns = array_values(array_filter([
            Schema::hasColumn(self::TABLE, 'auto_end_claimed_at') ? 'auto_end_claimed_at' : null,
            Schema::hasColumn(self::TABLE, 'auto_end_attempts') ? 'auto_end_attempts' : null,
            Schema::hasColumn(self::TABLE, 'auto_end_retry_at') ? 'auto_end_retry_at' : null,
        ]));

        if (!empty($columns)) {
            Schema::table(self::TABLE, function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
