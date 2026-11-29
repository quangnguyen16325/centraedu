<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('table_center_livekit_webhook_events')) {
            return;
        }

        Schema::create('table_center_livekit_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_id', 120)->unique();
            $table->string('event_type', 60);
            $table->string('room_name', 191)->nullable();
            $table->unsignedBigInteger('session_id')->nullable();
            $table->timestamp('processed_at')->useCurrent();

            $table->index(['event_type', 'room_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_livekit_webhook_events');
    }
};
