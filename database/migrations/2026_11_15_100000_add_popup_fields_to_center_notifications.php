<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_notification', function (Blueprint $table) {
            $table->boolean('show_as_popup')->default(false)->after('hinh_thuc');
            $table->dateTime('popup_starts_at')->nullable()->after('show_as_popup');
            $table->dateTime('popup_ends_at')->nullable()->after('popup_starts_at');
            $table->index(
                ['show_as_popup', 'popup_starts_at', 'popup_ends_at'],
                'center_notification_popup_schedule_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('table_center_notification', function (Blueprint $table) {
            $table->dropIndex('center_notification_popup_schedule_idx');
            $table->dropColumn(['show_as_popup', 'popup_starts_at', 'popup_ends_at']);
        });
    }
};
