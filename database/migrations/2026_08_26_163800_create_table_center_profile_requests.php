<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('table_center_profile_requests')) {
            Schema::create('table_center_profile_requests', function (Blueprint $table) {
                $table->id();
                $table->string('masv', 50);
                $table->json('changes')->nullable();
                $table->string('status', 20)->default('pending');
                $table->text('admin_note')->nullable();
                $table->string('approved_by', 255)->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();

                $table->index('masv');
                $table->index('status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_profile_requests');
    }
};
