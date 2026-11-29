<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Create the BBB webhook event receipt table.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_bbb_webhook_event')) {
            return;
        }

        Schema::create('table_center_bbb_webhook_event', function (Blueprint $table): void {
            $table->id();
            $table->char('event_key', 64)->unique();
            $table->string('event_type', 50);
            $table->string('domain', 191);
            $table->string('external_meeting_id', 191);
            $table->unsignedBigInteger('online_session_id')->nullable();
            $table->dateTime('occurred_at')->nullable();
            $table->string('status', 20);
            $table->unsignedSmallInteger('attempts')->default(1);
            $table->string('error_message', 500)->nullable();
            $table->dateTime('claimed_at')->nullable();
            $table->dateTime('processed_at')->nullable();
            $table->timestamps();

            $table->index(['external_meeting_id', 'event_type'], 'bbb_webhook_meeting_event_idx');
            $table->index(['status', 'claimed_at'], 'bbb_webhook_status_claim_idx');
            $table->index('online_session_id', 'bbb_webhook_session_idx');
        });
    }

    /**
     * Remove the BBB webhook event receipt table.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_bbb_webhook_event');
    }
};
