<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableAuditTrail extends Migration
{
    public function up(): void
    {
        Schema::create('table_audit_trail', function (Blueprint $table) {
            $table->id();
            $table->string('user_email', 150)->nullable()->comment('Email người thực hiện');
            $table->string('action', 100)->comment('Tên action/method');
            $table->string('module', 150)->comment('Handler hoặc Service thực hiện');
            $table->json('context')->nullable()->comment('Dữ liệu ngữ cảnh (id, masv, ...)');
            $table->string('ip', 45)->nullable()->comment('IP address');
            $table->timestamp('created_at')->useCurrent();

            $table->index('user_email');
            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_audit_trail');
    }
}
