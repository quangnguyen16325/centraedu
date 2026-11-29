<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_center_operation_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('masv', 50)->nullable();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('trang_thai', 30)->default('open');
            $table->string('created_by', 100);
            $table->string('resolved_by', 100)->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index('masv');
            $table->index('trang_thai');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_operation_tickets');
    }
};
