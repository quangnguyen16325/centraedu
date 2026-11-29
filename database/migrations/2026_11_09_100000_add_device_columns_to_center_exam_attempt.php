<?php

use App\Constants\CenterDeviceConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Store the device used to start each exam attempt.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(CenterDeviceConstants::ATTEMPT_TABLE)) {
            return;
        }

        $columns = [
            CenterDeviceConstants::DEVICE_TYPE => CenterDeviceConstants::DEVICE_TYPE_MAX_LENGTH,
            CenterDeviceConstants::OS_NAME => CenterDeviceConstants::OS_NAME_MAX_LENGTH,
            CenterDeviceConstants::BROWSER_NAME => CenterDeviceConstants::BROWSER_NAME_MAX_LENGTH,
            CenterDeviceConstants::USER_AGENT => CenterDeviceConstants::USER_AGENT_MAX_LENGTH,
        ];

        Schema::table(CenterDeviceConstants::ATTEMPT_TABLE, function (Blueprint $table) use ($columns): void {
            foreach ($columns as $column => $length) {
                if (!Schema::hasColumn(CenterDeviceConstants::ATTEMPT_TABLE, $column)) {
                    $table->string($column, $length)->nullable();
                }
            }
        });
    }

    /**
     * Remove device columns from exam attempts.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable(CenterDeviceConstants::ATTEMPT_TABLE)) {
            return;
        }

        Schema::table(CenterDeviceConstants::ATTEMPT_TABLE, function (Blueprint $table): void {
            foreach ([CenterDeviceConstants::USER_AGENT, CenterDeviceConstants::BROWSER_NAME, CenterDeviceConstants::OS_NAME, CenterDeviceConstants::DEVICE_TYPE] as $column) {
                if (Schema::hasColumn(CenterDeviceConstants::ATTEMPT_TABLE, $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
