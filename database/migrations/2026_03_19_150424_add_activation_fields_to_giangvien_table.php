<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_giangvien', function (Blueprint $table) {
            if (!Schema::hasColumn('table_giangvien', 'is_activated')) {
                $table->boolean('is_activated')->default(0)->after('password');
            }
            if (!Schema::hasColumn('table_giangvien', 'activated_at')) {
                $table->timestamp('activated_at')->nullable()->after('is_activated');
            }
            if (!Schema::hasColumn('table_giangvien', 'activation_token')) {
                $table->string('activation_token', 100)->nullable()->after('activated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_giangvien', function (Blueprint $table) {
            $cols = ['is_activated', 'activated_at', 'activation_token'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('table_giangvien', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
