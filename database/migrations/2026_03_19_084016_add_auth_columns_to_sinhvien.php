<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->string('password')->nullable()->after('email');
            $table->string('activation_token', 100)->nullable()->after('password');
            $table->tinyInteger('is_activated')->default(0)->after('activation_token');
            $table->timestamp('activated_at')->nullable()->after('is_activated');
        });
    }

    public function down(): void
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->dropColumn(['password', 'activation_token', 'is_activated', 'activated_at']);
        });
    }
};
