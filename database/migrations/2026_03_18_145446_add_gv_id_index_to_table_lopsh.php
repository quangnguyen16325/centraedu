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
        Schema::table('table_lopsh', function (Blueprint $table) {
            $table->index('gv_id', 'idx_lopsh_gv_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_lopsh', function (Blueprint $table) {
            $table->dropIndex('idx_lopsh_gv_id');
        });
    }
};
