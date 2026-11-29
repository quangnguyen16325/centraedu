<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('table_center_support_requests', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 50)->nullable();
            $table->string('title', 255);
            $table->string('category', 100);
            $table->string('priority', 50)->default('medium');
            $table->text('description');
            $table->json('attachments_json')->nullable();
            $table->string('status', 50)->default('pending');
            $table->string('created_by', 100)->nullable();
            $table->string('created_by_name', 255)->nullable();
            $table->string('created_by_role', 50)->default('student');
            $table->timestamps();

            $table->index('ticket_code');
            $table->index('category');
            $table->index('priority');
            $table->index('status');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_support_requests');
    }
};
