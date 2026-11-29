<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_center_device_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('user_type', 20)->comment('student or teacher');
            $table->unsignedBigInteger('user_id');
            $table->string('device_token', 500);
            $table->string('platform', 10)->default('android')->comment('android or ios');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['user_type', 'user_id', 'device_token'], 'uq_device_token');
            $table->index(['user_type', 'user_id'], 'idx_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_device_tokens');
    }
};
