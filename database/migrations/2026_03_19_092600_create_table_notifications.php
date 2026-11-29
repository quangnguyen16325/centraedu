<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('recipient_masv', 20)->nullable();  // SV recipient
            $table->string('recipient_email')->nullable();       // or by email
            $table->string('type', 50);                          // exam_reminder, deadline, score, system
            $table->string('title');
            $table->text('message');
            $table->string('link')->nullable();                  // e.g. /sv/exam/5
            $table->boolean('is_read')->default(false);
            $table->boolean('is_emailed')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['recipient_masv', 'is_read']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_notifications');
    }
};
