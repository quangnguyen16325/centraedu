<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add Zoom user license metadata to pooled accounts.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_zoom_accounts', function (Blueprint $table): void {
            $table->string('zoom_user_id', 100)->nullable()->after('email');
            $table->unsignedTinyInteger('user_type')->nullable()->after('zoom_user_id');
            $table->timestamp('license_checked_at')->nullable()->after('user_type');
        });
    }

    /**
     * Remove Zoom user license metadata from pooled accounts.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_zoom_accounts', function (Blueprint $table): void {
            $table->dropColumn(['zoom_user_id', 'user_type', 'license_checked_at']);
        });
    }
};
