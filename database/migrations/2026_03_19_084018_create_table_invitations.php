<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_invitations', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('token', 100)->unique();
            $table->string('role', 30)->default('sinhvien'); // sinhvien | giangvien
            $table->string('invited_by')->nullable(); // admin email
            $table->enum('status', ['pending', 'accepted', 'expired'])->default('pending');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['email', 'status']);
            $table->index('token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_invitations');
    }
};
