<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_center_header_notification_reads', function (Blueprint $table) {
            $table->id();
            $table->string('user_email', 191);
            $table->string('item_type', 30);
            $table->unsignedBigInteger('item_id')->default(0);
            $table->timestamp('read_at')->nullable();
            $table->unique(['user_email', 'item_type', 'item_id'], 'center_header_notification_reads_uniq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_header_notification_reads');
    }
};
