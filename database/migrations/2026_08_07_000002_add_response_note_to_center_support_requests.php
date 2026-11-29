<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('table_center_support_requests', function (Blueprint $table) {
            $table->text('response_note')->nullable()->after('status');
            $table->string('resolved_by', 100)->nullable()->after('response_note');
            $table->timestamp('resolved_at')->nullable()->after('resolved_by');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_support_requests', function (Blueprint $table) {
            $table->dropColumn(['response_note', 'resolved_by', 'resolved_at']);
        });
    }
};
