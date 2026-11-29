<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Create classroom moderation state tables.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('table_center_classroom_participant_moderations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->string('participant_identity', 150);
            $table->boolean('microphone_blocked')->default(false);
            $table->boolean('camera_blocked')->default(false);
            $table->boolean('screen_share_blocked')->default(true);
            $table->boolean('annotation_blocked')->default(true);
            $table->unsignedBigInteger('revision')->default(0);
            $table->string('updated_by', 150)->nullable();
            $table->timestamps();

            $table->unique(
                ['online_session_id', 'participant_identity'],
                'session_participant_moderation_unique'
            );
            $table->foreign('online_session_id', 'participant_moderation_session_fk')
                ->references('id')
                ->on('table_center_online_session')
                ->cascadeOnDelete();
        });

        Schema::create('table_center_classroom_screen_share_states', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->string('room_name', 191);
            $table->string('owner_identity', 150)->nullable();
            $table->string('lease_token', 64)->nullable();
            $table->timestamp('lease_expires_at')->nullable();
            $table->unsignedBigInteger('revision')->default(0);
            $table->timestamps();

            $table->unique('room_name', 'room_screen_share_unique');
            $table->index('online_session_id', 'screen_share_session_index');
            $table->index('lease_expires_at', 'screen_share_lease_expiry_index');
            $table->foreign('online_session_id', 'screen_share_session_fk')
                ->references('id')
                ->on('table_center_online_session')
                ->cascadeOnDelete();
        });
    }

    /**
     * Remove classroom moderation state tables.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_classroom_screen_share_states');
        Schema::dropIfExists('table_center_classroom_participant_moderations');
    }
};
