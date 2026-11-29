<?php

use App\Constants\ZoomRecordingModeConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add recording policies to Zoom accounts and sessions.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_zoom_accounts', function (Blueprint $table): void {
            $table->string('recording_mode', 20)
                ->default(ZoomRecordingModeConstants::DEFAULT)
                ->after('client_secret');
        });

        Schema::table('table_center_online_session', function (Blueprint $table): void {
            $table->string('recording_mode', 20)
                ->nullable()
                ->after('zoom_account_id');
        });
    }

    /**
     * Remove recording policies from Zoom accounts and sessions.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_online_session', function (Blueprint $table): void {
            $table->dropColumn('recording_mode');
        });

        Schema::table('table_center_zoom_accounts', function (Blueprint $table): void {
            $table->dropColumn('recording_mode');
        });
    }
};
