<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('table_center_exam', 'password')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                $table->string('password')->nullable()->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('table_center_exam', 'password')) {
            Schema::table('table_center_exam', function (Blueprint $table) {
                $table->dropColumn('password');
            });
        }
    }
};
