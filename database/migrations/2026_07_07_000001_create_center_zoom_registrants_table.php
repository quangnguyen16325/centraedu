<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasTable('table_center_zoom_registrants')) {
            return;
        }

        Schema::create('table_center_zoom_registrants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->string('masv', 50);
            $table->string('email', 120);
            $table->string('full_name', 255)->nullable();
            $table->string('zoom_meeting_id', 50);
            $table->unsignedBigInteger('zoom_account_id')->nullable();
            $table->string('registrant_id', 150)->nullable();
            $table->text('join_url')->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('last_error')->nullable();
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->unique(['online_session_id', 'masv'], 'uq_center_zoom_registrant_session_masv');
            $table->index(['zoom_meeting_id', 'email'], 'idx_center_zoom_registrant_meeting_email');
            $table->index(['status', 'updated_at'], 'idx_center_zoom_registrant_status_updated');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_zoom_registrants');
    }
};
