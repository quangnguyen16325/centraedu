<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_notification', function (Blueprint $table) {
            $table->unsignedBigInteger('email_template_id')->nullable()->after('hinh_thuc');
            $table->index('email_template_id', 'center_notification_email_template_idx');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_notification', function (Blueprint $table) {
            $table->dropIndex('center_notification_email_template_idx');
            $table->dropColumn('email_template_id');
        });
    }
};
