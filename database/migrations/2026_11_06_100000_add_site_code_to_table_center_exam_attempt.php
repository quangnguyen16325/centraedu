<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    private const TABLE = 'table_center_exam_attempt';

    private const COLUMN = 'site_code';

    private const INDEX = 'center_exam_attempt_site_code_idx';

    /**
     * Store the site each exam attempt was started on.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(self::TABLE) || Schema::hasColumn(self::TABLE, self::COLUMN)) {
            return;
        }

        Schema::table(self::TABLE, function (Blueprint $table): void {
            $table->string(self::COLUMN, 20)->nullable()->after('participant_type');
            $table->index(self::COLUMN, self::INDEX);
        });
    }

    /**
     * Remove the attempt site column.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable(self::TABLE) || !Schema::hasColumn(self::TABLE, self::COLUMN)) {
            return;
        }

        Schema::table(self::TABLE, function (Blueprint $table): void {
            $table->dropIndex(self::INDEX);
            $table->dropColumn(self::COLUMN);
        });
    }
};
