<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_center_notification', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('content')->nullable();
            $table->enum('loai', ['info', 'warning', 'success', 'urgent'])->default('info');
            $table->enum('target', ['all', 'class', 'student'])->default('all');
            $table->unsignedBigInteger('center_lhp_id')->nullable(); // if target=class
            $table->string('masv', 20)->nullable();                   // if target=student
            $table->string('sent_by', 100)->nullable();
            $table->timestamps();

            $table->index(['target', 'center_lhp_id']);
        });

        Schema::create('table_center_notification_read', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('notification_id');
            $table->string('masv', 20);
            $table->timestamp('read_at')->nullable();
            $table->unique(['notification_id', 'masv']);
            $table->foreign('notification_id')->references('id')->on('table_center_notification')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_notification_read');
        Schema::dropIfExists('table_center_notification');
    }
};
