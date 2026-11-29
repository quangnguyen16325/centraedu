<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Add requester and intake information.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_support_requests', function (Blueprint $table) {
            $table->string('requester_name', 255)->nullable()->after('created_by_role');
            $table->string('requester_email', 255)->nullable()->after('requester_name');
            $table->string('requester_phone', 30)->nullable()->after('requester_email');
            $table->string('source_channel', 20)->nullable()->after('requester_phone');
        });
    }

    /**
     * Remove requester and intake information.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_support_requests', function (Blueprint $table) {
            $table->dropColumn(['requester_name', 'requester_email', 'requester_phone', 'source_channel']);
        });
    }
};
