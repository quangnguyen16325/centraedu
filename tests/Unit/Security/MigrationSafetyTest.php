<?php

namespace Tests\Unit\Security;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrationSafetyTest extends TestCase
{
    /**
     * Ensure no raw SQL scripts remain inside database/migrations.
     *
     * @return void
     */
    public function testNoRawSqlScriptsInMigrationsDirectory(): void
    {
        $sqlFiles = glob(database_path('migrations/*.sql')) ?: [];

        $this->assertSame([], $sqlFiles);
    }

    /**
     * Ensure password reset migrations no longer inject hardcoded weak passwords.
     *
     * @return void
     */
    public function testWeakPasswordResetMigrationsAreDisabled(): void
    {
        $reset123456 = file_get_contents(database_path('migrations/2026_03_19_205400_reset_passwords_to_123456.php'));
        $setDefault = file_get_contents(database_path('migrations/2026_03_19_204300_set_default_passwords.php'));

        $this->assertIsString($reset123456);
        $this->assertIsString($setDefault);
        $this->assertStringNotContainsString('123456', $reset123456);
        $this->assertStringNotContainsString('Hash::make', $reset123456);
        $this->assertStringNotContainsString('vku@2024', $setDefault);
        $this->assertStringNotContainsString('Hash::make', $setDefault);
    }

    /**
     * Ensure attendance adjustment migration does not drop existing table in up().
     *
     * @return void
     */
    public function testAttendanceAdjustmentMigrationDoesNotDropExistingTableInUp(): void
    {
        $content = file_get_contents(database_path('migrations/2026_10_28_225500_add_salary_and_attendance_adjustment_tables.php'));
        $this->assertIsString($content);

        $upPos = strpos($content, 'function up()');
        $downPos = strpos($content, 'function down()');
        $this->assertNotFalse($upPos);
        $this->assertNotFalse($downPos);

        $upBody = substr($content, $upPos, $downPos - $upPos);
        $this->assertStringNotContainsString('dropIfExists', $upBody);
        $this->assertStringContainsString("if (!Schema::hasTable('table_center_teacher_attendance_adjustment'))", $upBody);
    }

    /**
     * Ensure duplicate table migrations do not drop tables owned by earlier migrations in down().
     *
     * @return void
     */
    public function testDuplicateTableMigrationsDoNotDropSharedTablesOnRollback(): void
    {
        $fcm = file_get_contents(database_path('migrations/2026_04_26_190000_create_fcm_tables.php'));
        $attendance = file_get_contents(database_path('migrations/2026_03_30_003028_create_center_attendance_tables.php'));

        $this->assertIsString($fcm);
        $this->assertIsString($attendance);
        $this->assertStringNotContainsString("Schema::dropIfExists('table_center_device_tokens')", $fcm);
        $this->assertStringNotContainsString("Schema::dropIfExists('table_center_diemdanh')", $attendance);
    }

    /**
     * Ensure all migrations using DB::statement guard MySQL-only DDL against SQLite.
     *
     * @return void
     */
    public function testDbStatementMigrationsGuardSqliteDriver(): void
    {
        $files = glob(database_path('migrations/*.php')) ?: [];
        $unguarded = [];

        foreach ($files as $file) {
            $content = file_get_contents($file);

            if (is_string($content) && str_contains($content, 'DB::statement')) {
                if (!str_contains(strtolower($content), 'sqlite') && !str_contains($content, 'getDriverName')) {
                    $unguarded[] = basename($file);
                }
            }
        }

        $this->assertSame([], $unguarded);
    }

    /**
     * Ensure the additive schema reconciliation migration safely runs up and down on SQLite.
     *
     * @return void
     */
    public function testReconcileSchemaHygieneMigrationRunsUpAndDownCleanly(): void
    {
        Schema::dropIfExists('table_center_device_tokens');
        Schema::dropIfExists('table_center_diemdanh');

        Schema::create('table_center_device_tokens', function (Blueprint $table): void {
            $table->id();
            $table->string('user_type', 20);
            $table->unsignedBigInteger('user_id');
            $table->string('device_token', 500);
            $table->string('platform', 10)->default('android');
            $table->timestamps();
        });

        Schema::create('table_center_diemdanh', function (Blueprint $table): void {
            $table->id();
            $table->string('masv', 20);
            $table->unsignedBigInteger('center_lhp_id');
            $table->date('ngay');
            $table->string('trang_thai', 20)->default('present');
            $table->timestamps();
        });

        $migration = require database_path('migrations/2026_11_25_010000_reconcile_center_schema_hygiene.php');
        $migration->up();

        $this->assertTrue(Schema::hasColumn('table_center_device_tokens', 'device_name'));
        $this->assertTrue(Schema::hasColumn('table_center_device_tokens', 'app_version'));

        // Re-running up() must remain idempotent.
        $migration->up();

        $migration->down();
        $this->assertFalse(Schema::hasColumn('table_center_device_tokens', 'device_name'));
        $this->assertFalse(Schema::hasColumn('table_center_device_tokens', 'app_version'));
    }
}
